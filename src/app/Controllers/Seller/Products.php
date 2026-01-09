<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Libraries\ProductImageManager;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\ProductPhotoModel;
use CodeIgniter\Files\File;
use Config\Services;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Exception;

class Products extends SellerBaseController
{
    protected $imageManager;

    public function initController(RequestInterface $request,ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->imageManager = new ProductImageManager();
    }

    // Vérifie que le produit appartient bien au vendeur connecté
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
        
        $seller = $this->sellerModel->find($userId);
        $isSellerValidated = $seller && $seller->isActive();

        $myProducts = $this->productModel->getSellerProducts($userId, 12);
        $pager = $this->productModel->pager;

        try {
            $totalProducts = $this->productModel->countSellerProducts($userId);
            $lowStockCount = $this->productModel->countSellerLowStock($userId, 5);
        } catch (Exception $e) {
            $totalProducts = 0;
            $lowStockCount = 0;
        }

        return view('seller/products/index', [
            'myProducts'        => $myProducts,
            'currentSellerId'   => $userId,
            'pager'             => $pager,
            'isSellerValidated' => $isSellerValidated,
            'stats'             => [
                'total'    => $totalProducts,
                'lowStock' => $lowStockCount
            ]
        ]);
    }

    // Affiche les détails d'un produit
    public function show($id = null)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->back()->with('error', 'Produit non trouvé');
        }

        return view('Seller/Products/show', ['product' => $product]);
    }

    // Affiche le formulaire de création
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
        
        if ($newId = $this->productModel->insert($input)) {
             return redirect()->to('seller/products/' . $newId . '/edit')->with('message', 'Produit créé ! Vous pouvez maintenant ajouter des photos.');
        } 
        
        return redirect()->back()
                         ->withInput()
                         ->with('error', implode('<br>', $this->productModel->errors()));
    }

    // Affiche le formulaire de modification
    public function edit($productId)
    {
        $product = $this->verifyProductOwnership((int)$productId);
        if (!$product) {
            return redirect()->to('seller/products')->with('error', 'Produit introuvable ou accès refusé.');
        }

        // Nettoyage des photos orphelines
        $this->imageManager->cleanupMissingFiles((int)$productId);

        $photos = $this->photoModel->where('product_id', $productId)->orderBy('display_order', 'ASC')->findAll();
        $categories = $this->categoryModel->orderBy('name', 'ASC')->findAll();

        return view('seller/products/edit', [
            'product'         => $product,
            'photos'          => $photos,
            'categories'      => $categories,
            'currentSellerId' => $this->getSellerId()
        ]);
    }


    // Traite la mise à jour des infos texte + photos
    public function update(int $productId)
    {
        $product = $this->verifyProductOwnership($productId);
        if (!$product) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }

        // --- GESTION DES PHOTOS VIA FAÇADE ---
        // La Façade simplifie toute la logique complexe de gestion des fichiers
        // (validation, comptage, upload, redimensionnement, DB)
        
        $this->imageManager->cleanupMissingFiles($productId);
        $currentPhotoCount = $this->imageManager->countPhotos($productId);
        
        $files = $this->request->getFileMultiple('photos');
        
        // Pré-calcul pour la règle "Max 10 images" (aligné avec la Façade)
        $validFiles = [];
        if ($files) {
            foreach($files as $f) {
                if ($f->isValid() && !$f->hasMoved()) {
                    $validFiles[] = $f;
                }
            }
        }
        $newPhotoCount = count($validFiles);

        // Règle 1 : Au moins une image (si on a tout supprimé et qu'on n'en rajoute pas)
        if ($currentPhotoCount === 0 && $newPhotoCount === 0) {
            return redirect()->back()->withInput()->with('error', 'Le produit doit obligatoirement avoir au moins une photo.');
        }

        // Traitement upload via la Façade
        $photoResult = ['uploaded' => [], 'errors' => []];
        if ($newPhotoCount > 0) {
            $photoResult = $this->imageManager->processUploads($productId, $files);
        }
        
        $filesUploaded = !empty($photoResult['uploaded']);
        
        // --- GESTION TEXTE ---
        $product->fill($this->request->getPost());
        $textChanged = $product->hasChanged();

        if (!$textChanged && !$filesUploaded) {
             if (!empty($photoResult['errors'])) {
                 return redirect()->to("seller/products/$productId/edit")->with('error', implode('<br>', $photoResult['errors']));
             }
             return redirect()->to("seller/products/$productId/edit")->with('message', 'Aucune modification nécessaire.');
        }

        // Si ajout de photos sur produit validé -> repasse en pending (sauf si admin a désactivé ça, mais ici c'est la règle par défaut)
        // L'utilisateur a demandé que la SUPPRESSION ne remette pas en attente. L'AJOUT devrait probablement le faire (car nouvelle image potentiellement inappropriée).
        if ($filesUploaded && in_array($product->product_status, [STATUS_APPROVED, STATUS_REFUSED])) {
            $product->product_status = STATUS_PENDING;
            $product->refusal_reason = null;
        }

        try {
            if ($this->productModel->save($product)) {
                $msgs = [];
                if ($textChanged) $msgs[] = 'Informations mises à jour.';
                if ($filesUploaded) $msgs[] = count($photoResult['uploaded']) . ' photo(s) ajoutée(s).';
                
                // Si erreurs uploads partiels
                if (!empty($photoResult['errors'])) {
                     session()->setFlashdata('error', implode('<br>', $photoResult['errors']));
                }

                $msgStr = implode(' ', $msgs);
                if ($product->product_status === STATUS_PENDING && ($textChanged || $filesUploaded)) {
                    $msgStr .= ' En attente de validation.';
                }
                
                return redirect()->to("seller/products/$productId/edit")->with('message', $msgStr);
            }
        } catch (\CodeIgniter\Database\Exceptions\DataException $e) {
            // Gère le cas où seul l'upload a eu lieu (save() lance exception si pas de chgt entité)
            if ($filesUploaded) {
                 return redirect()->to("seller/products/$productId/edit")->with('message', count($photoResult['uploaded']) . ' photo(s) ajoutée(s).');
            }
            return redirect()->to("seller/products/$productId/edit")->with('message', 'Aucune modification nécessaire.');
        }

        return redirect()->back()
                         ->withInput()
                         ->with('error', implode('<br>', $this->productModel->errors()));
    }

    // Supprime définitivement un produit
    public function delete(?int $productId = null)
    {
        if (!$productId) {
            return $this->responseOrFail('ID manquant', 404);
        }

        $product = $this->verifyProductOwnership((int)$productId);
        if (!$product) {
            return redirect()->to('seller/products')->with('error', "Action non autorisée.");
        }

        $this->imageManager->deleteAll($productId);
        
        $forceDelete = true; 
        if ($this->productModel->delete($productId, $forceDelete)) {
             return redirect()->to('seller/products')->with('message', 'Produit supprimé définitivement.');
        } 
        
        $errors = $this->productModel->errors();
        $errorMsg = !empty($errors) ? implode(', ', $errors) : 'Erreur inconnue.';
        
        return redirect()->to('seller/products')->with('error', 'Erreur : ' . $errorMsg);
    }



    // supprime une photo
    public function deletePhoto(int $photoId)
    {
        $photo = $this->photoModel->asArray()->find($photoId);
        
        if (!$photo) {
            return $this->responseOrFail('Photo introuvable', 404);
        }

        $product = $this->verifyProductOwnership($photo['product_id']);
        if (!$product) {
             return $this->responseOrFail('Accès interdit : ce n\'est pas votre produit.', 403);
        }

        // VERIFICATION : Empêcher la suppression de la dernière photo
        $count = $this->photoModel->where('product_id', $product->id)->countAllResults();
        if ($count <= 1) {
            if ($this->request->isAJAX()) {
                return $this->responseOrFail('Impossible de supprimer la dernière photo. Un produit doit avoir au moins une image.', 400);
            }
            return redirect()->back()->with('error', 'Impossible de supprimer la dernière photo. Un produit doit avoir au moins une image.');
        }

        $this->imageManager->deletePhoto($photo);
        
        // Note: Suppression de la logique de reset de statut (demande utilisateur).
        // Le produit reste validé même si on supprime une photo (sauf s'il n'en a plus, mais bloqué ci-dessus).

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'id' => $photoId]);
        }

        return redirect()->to("seller/products/" . $photo['product_id'] . "/edit")->with('message', 'Photo supprimée.');
    }

    // reset toutes les photos
    public function resetPhotos($productId)
    {
        // Action désactivée car on doit garder une photo
        return redirect()->back()->with('error', "Action impossible : le produit doit conserver au moins une photo.");
    }

}
