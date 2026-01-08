<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Libraries\ProductImageManager;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\ProductPhotoModel;
use App\Models\ReviewModel;
use App\Models\CartItemModel;
use CodeIgniter\Files\File;
use Config\Services;
use Exception;

class Products extends SellerBaseController
{
    protected $imageManager;
    protected $reviewModel;
    protected $cartItemModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->imageManager = new ProductImageManager();
        $this->reviewModel = new ReviewModel();
        $this->cartItemModel = new CartItemModel();
    }

    private function verifyProductOwnership(int $productId): ?object
    {
        $userId = $this->getSellerId();
        $product = $this->productModel->withDeleted()->find($productId);

        if (!$product || $product->seller_id != $userId) {
            return null;
        }

        return $product;
    }

    //page qui liste les produits
    public function index()
    {
        $userId = $this->getSellerId();
        
        // On récupère les produits ET leur image principale en une seule fois
        $myProducts = $this->productModel->getSellerProducts($userId, 12);
        $pager = $this->productModel->pager;

        // Statistiques
        try {
            $totalProducts = $this->productModel->countSellerProducts($userId);
            $lowStockCount = $this->productModel->countSellerLowStock($userId, 5);
        } catch (Exception $e) {
            $totalProducts = 0;
            $lowStockCount = 0;
        }

        return view('seller/products/index', [
            'myProducts'      => $myProducts,
            'currentSellerId' => $userId,
            'pager'           => $pager,
            'stats'           => [
                'total'    => $totalProducts,
                'lowStock' => $lowStockCount
            ]
        ]);
    }

    /**
     * Show a product
     * 
     * @param int $id Product ID
     */
    public function show($id = null)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->back()->with('error', 'Produit non trouvé');
        }

        return view('Seller/Products/show', ['product' => $product]);
    }

    /**
     * Display the form to create a new product
     */
    public function new()
    {
        $categories = $this->categoryModel->orderBy('name', 'ASC')->findAll();
        return view('seller/products/create', ['categories' => $categories]);
    }

    // Traite le formulaire de création soumis
    public function create()
    {
        $input = $this->request->getPost();
        $input['seller_id'] = $this->getSellerId();
        $input['product_status'] = defined('STATUS_PENDING') ? STATUS_PENDING : 1;
        
        // insertion via le modèle et donc validation gere par le model
        if ($newId = $this->productModel->insert($input)) {
             // Succès : on redirige
             return redirect()->to('seller/products/' . $newId . '/edit')->with('message', 'Produit créé ! Vous pouvez maintenant ajouter des photos.');
        } 
        
        // 3. Echec (Validation ou Erreur SQL)
        // On récupère les erreurs directement depuis le modèle
        return redirect()->back()
                         ->withInput()
                         ->with('error', implode('<br>', $this->productModel->errors()));
    }

    // Affiche le formulaire de modification
    public function edit($productId)
    {
        // Nettoyage préventif des orphans
        $this->imageManager->cleanupMissingFiles((int)$productId);

        $product = $this->productModel->find($productId); // find() excludes soft deletes by default
        
        // SECURITE : On vérifie que le produit appartient bien au vendeur connecté !
        $currentSellerId = $this->getSellerId();
        
        if (!$product) {
            return redirect()->to('seller/products')->with('error', 'Produit introuvable (ID: ' . $productId . ')');
        }

        if ((int)$product->seller_id !== (int)$currentSellerId) {
             return redirect()->to('seller/products')->with('error', 'Accès refusé. Produit appartient à ' . $product->seller_id . ' mais vous êtes ' . $currentSellerId);
        }

        // On récupère les photos existantes ordonnées pour l'affichage
        $photos = $this->photoModel->where('product_id', $productId)->orderBy('display_order', 'ASC')->findAll();
        $categories = $this->categoryModel->orderBy('name', 'ASC')->findAll();

        return view('seller/products/edit', [
            'product'         => $product,
            'photos'          => $photos,
            'categories'      => $categories,
            'currentSellerId' => $this->getSellerId()
        ]);
    }

    // Traite la mise à jour des infos texte du produit
    public function update(int $productId)
    {
        // 1. Vérifie que le produit appartient bien au vendeur
        $product = $this->verifyProductOwnership($productId);
        if (!$product) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }

        // Capture l'état AVANT modification pour comparaison
        $currentStatus = $product->product_status;
        $originalData  = $product->toArray(); 

        // 2. Remplissage de l'entité avec les nouvelles données
        $product->fill($this->request->getPost());

        // 3. LOGIQUE METIER : Doit-on réinitialiser le statut ?
        $shouldResetStatus = false;
        
        // On check manuellement les vrais changements pour éviter les faux positifs (ex: "10.00" vs "10")
        $hasRealChanges = false;
        $allFields = array_keys($this->request->getPost());
        // On filtre les champs techniques que l'user ne modifie pas vraiment ou qui sont gérés auto
        $ignoredFields = ['csrf_test_name', 'product_id', 'seller_id', 'created_at', 'updated_at', 'deleted_at']; 
        
        foreach ($allFields as $field) {
            if (in_array($field, $ignoredFields)) continue;
            
            // On vérifie si le champ existe dans l'entité originale
            if (!array_key_exists($field, $originalData)) continue;

            $newValue = $this->request->getPost($field);
            $oldValue = $originalData[$field];

            // Normalisation pour comparaison propre (trim, retours chariot, types)
            $strNew = trim((string)$newValue);
            $strOld = trim((string)$oldValue);
            
            // Gestion spécifique des retours à la ligne (Windows vs Unix)
            $strNew = str_replace("\r\n", "\n", $strNew);
            $strOld = str_replace("\r\n", "\n", $strOld);

            if ($strNew !== $strOld) {
                // log_message('debug', "Field $field changed: '$strOld' -> '$strNew'");
                $hasRealChanges = true;
                break;
            }
        }
        
        // A. Si le produit était refusé, toute modification réelle le remet en file d'attente
        if ($currentStatus === STATUS_REFUSED && $hasRealChanges) {
            $shouldResetStatus = true;
        }
        // B. Si le produit était déjà validé, on vérifie si des champs critiques ont changé
        elseif ($currentStatus === STATUS_APPROVED) {
            $sensitiveFields = [
                'title', 'short_description', 'long_description', 
                'price', 'category_id', 'dimensions', 'material'
            ];

            foreach ($sensitiveFields as $field) {
                $newValue = $product->$field;
                $oldValue = $originalData[$field] ?? null;

                 // Normalisation idem
                 $strNew = trim((string)$newValue);
                 $strOld = trim((string)$oldValue);
                 $strNew = str_replace("\r\n", "\n", $strNew);
                 $strOld = str_replace("\r\n", "\n", $strOld);

                if ($strNew !== $strOld) {
                    $shouldResetStatus = true;
                    break; 
                }
            }
        }

        if ($shouldResetStatus) {
            $product->product_status = STATUS_PENDING;
            $product->refusal_reason = null; 
        }
        
        // Anti-Spam : Si rien n'a changé, pas la peine de sauvegarder ou notifier
        if (!$hasRealChanges) {
             return redirect()->to('seller/products/' . $productId . '/edit')->with('message', 'Aucune modification détectée.');
        }

        // 4. Sauvegarde via le Modèle
        // La validation se lance AUTOMATIQUEMENT ici aussi
        if ($this->productModel->save($product)) {
            $msg = 'Informations mises à jour.';
            if ($shouldResetStatus) {
                $msg .= ' Le produit est repassé en attente de validation suite aux modifications.';
            }
            return redirect()->to('seller/products/' . $productId . '/edit')->with('message', $msg);
        } 
        
        // 5. En cas d'erreur de validation
        return redirect()->back()
                         ->withInput()
                         ->with('error', implode('<br>', $this->productModel->errors()));
    }

    // Supprime définitivement un produit
    public function delete(?int $productId = null)
    {
        // En mode Resource, l'ID est passé en argument.
        // Si $productId est null, on renvoie 404
        if (!$productId) {
            return $this->responseOrFail('ID marquant', 404);
        }

        // On inclut les deleted pour pouvoir tout nettoyer meme si soft-deleted
        $product = $this->productModel->withDeleted()->find($productId);
        $userId = $this->getSellerId();

        // Sécurité
        if (!$product || $product->seller_id != $userId) {
            return redirect()->to('seller/products')->with('error', "Action non autorisée.");
        }

        // 1. Suppression des photos physicques et BDD via le Manager
        $this->imageManager->deleteAll($productId);
        
        // 2. Suppression des avis associés
        $this->reviewModel->where('product_id', $productId)->delete();

        // 3. Suppression des paniers
        $this->cartItemModel->where('product_id', $productId)->delete();
        
        // 4. Suppression du produit en BDD
        $forceDelete = true; // On force la suppression hard pour tout nettoyer
        if ($this->productModel->delete($productId, $forceDelete)) {
             return redirect()->to('seller/products')->with('message', 'Produit supprimé définitivement.');
        } 
        
        $errors = $this->productModel->errors();
        $errorMsg = !empty($errors) ? implode(', ', $errors) : 'Erreur inconnue (FK constraint?)';
        
        return redirect()->to('seller/products')->with('error', 'Erreur : ' . $errorMsg);
    }

    // Gere l'upload des photos
    public function uploadPhotos(int $productId)
    {
        // 1. On récupère le produit et on vérifie qu'il appartient au vendeur
        $product = $this->verifyProductOwnership($productId);
        if (!$product) {
            return $this->responseOrFail('Produit introuvable ou accès refusé.', 403);
        }

        // 2. Nettoyage préventif
        $this->imageManager->cleanupMissingFiles($productId);

        // 3. Vérification du quotat : Max 5 photos par produit
        $maxPhotos = 5;
        $currentCount = $this->photoModel->where('product_id', $productId)->countAllResults();
        $files = $this->request->getFileMultiple('photos');
        
        if ($files && ($currentCount + count($files)) > $maxPhotos) {
            return $this->responseOrFail("Limite atteinte : $maxPhotos photos max.", 400);
        }

        // 4. Délégation du traitement au Manager
        // Le Manager gère la validation, le déplacement, l'optimisation et l'insertion BDD
        $result = $this->imageManager->processUploads($productId, $files);
        
        $uploadedData = $result['uploaded'];
        $errors       = $result['errors'];

        // 5. Mise à jour du statut du produit s'il y a eu de nouveaux uploads
        if (!empty($uploadedData)) {
            // Ajouter une photo change l'apparence du produit -> Revalidation nécessaire
            if (in_array($product->product_status, [STATUS_APPROVED, STATUS_REFUSED])) {
                $product->product_status = STATUS_PENDING;
                $product->refusal_reason = null;
                $this->productModel->save($product);
            }
        }

        // 6. Réponse (JSON pour AJAX/Dropzone, Redirection pour formulaire classique)
        if ($this->request->isAJAX()) {
             // Cas d'erreur totale
            if (!empty($errors) && empty($uploadedData)) {
                 return $this->response->setJSON(['errors' => $errors])->setStatusCode(400);
            }
            // Cas partiel
            if (!empty($errors)) {
                 return $this->response->setJSON([
                    'message' => 'Upload partiel',
                    'uploaded' => $uploadedData,
                    'errors' => $errors
                ])->setStatusCode(207);
            }
            // Succès total
            return $this->response->setJSON([
                'message'  => 'Photos uploadées avec succès',
                'uploaded' => $uploadedData
            ]);
        }
        
        // Redirection classique
        if (!empty($errors)) {
            return redirect()->back()->with('error', implode('<br>', $errors));
        }
        return redirect()->to("seller/products/edit/$productId")->with('message', count($uploadedData) . " photos ajoutées.");
    }
    
    // supprime une photo
    public function deletePhoto(int $photoId)
    {
        $photo = $this->photoModel->asArray()->find($photoId);
        
        if (!$photo) {
            return $this->responseOrFail('Photo introuvable', 404);
        }

        // 🚨 SECURITE : on vérifie que la photo appartient à un de ME produits
        $product = $this->verifyProductOwnership($photo['product_id']);
        if (!$product) {
             return $this->responseOrFail('Accès interdit : ce n\'est pas votre produit.', 403);
        }

        // Délégation de la suppression au Manager
        $this->imageManager->deletePhoto($photo);
        
        // Reset status si on supprime une photo visible sur un produit validé/refusé
        if (in_array($product->product_status, [STATUS_APPROVED, STATUS_REFUSED])) {
            $product->product_status = STATUS_PENDING;
            $product->refusal_reason = null;
            $this->productModel->save($product);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'id' => $photoId]);
        }

        return redirect()->to("seller/products/edit/" . $photo['product_id'])->with('message', 'Photo supprimée.');
    }

    // reset toutes les photos
    public function resetPhotos($productId)
    {
        $product = $this->verifyProductOwnership($productId);
        if (!$product) {
            return redirect()->back()->with('error', "Action non autorisée.");
        }

        // Délégation au Manager
        $this->imageManager->deleteAll($productId);
        
        // Reset statut car le produit n'a plus d'images
        if (in_array($product->product_status, [STATUS_APPROVED, STATUS_REFUSED])) {
            $product->product_status = STATUS_PENDING;
            $product->refusal_reason = null;
            $this->productModel->save($product);
        }

        if ($this->request->isAJAX()) {
             return $this->response->setJSON(['status' => 'cleared']);
        }
        
        return redirect()->to("seller/products/edit/$productId")->with('message', 'Galerie réinitialisée.');
    }

}
