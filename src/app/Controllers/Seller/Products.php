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
<<<<<<< HEAD
        $seller = $this->sellerModel->find($userId);
=======
>>>>>>> 14-creaton-vue-vendeur-gestion-de-l-uploads-des-images
        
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
            'myProducts'      => $myProducts,
            'currentSellerId' => $userId,
<<<<<<< HEAD
            'isSellerValidated' => $seller && $seller->isActive(),
=======
>>>>>>> 14-creaton-vue-vendeur-gestion-de-l-uploads-des-images
            'pager'           => $pager,
            'stats'           => [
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
<<<<<<< HEAD
        $seller = $this->sellerModel->find($this->getSellerId());
        if (!$seller || !$seller->isActive()) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas ajouter de produit tant que votre compte n\'est pas validé.');
        }

=======
>>>>>>> 14-creaton-vue-vendeur-gestion-de-l-uploads-des-images
        $categories = $this->categoryModel->orderBy('name', 'ASC')->findAll();
        return view('seller/products/create', ['categories' => $categories]);
    }

    // Traite le formulaire de création soumis
    public function create()
    {
<<<<<<< HEAD
        $seller = $this->sellerModel->find($this->getSellerId());
        if (!$seller || !$seller->isActive()) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas ajouter de produit tant que votre compte n\'est pas validé.');
        }

=======
>>>>>>> 14-creaton-vue-vendeur-gestion-de-l-uploads-des-images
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

    // Traite la mise à jour des infos texte du produit
    public function update(int $productId)
    {
        $product = $this->verifyProductOwnership($productId);
        if (!$product) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }

        // Remplissage de l'entité
        $product->fill($this->request->getPost());

        if (!$product->hasChanged()) {
             return redirect()->to("seller/products/$productId/edit")->with('message', 'Aucune modification détectée. (Controller check)');
        }

        if ($this->productModel->save($product)) {
            $msg = 'Informations mises à jour.';
            if ($product->product_status === STATUS_PENDING && $product->hasChanged('product_status')) {
                $msg .= ' Le produit est repassé en attente de validation suite aux modifications.';
            }
            return redirect()->to("seller/products/$productId/edit")->with('message', $msg);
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

    // Gere l'upload des photos
    public function uploadPhotos(int $productId)
    {
        $product = $this->verifyProductOwnership($productId);
        if (!$product) {
            return $this->responseOrFail('Produit introuvable ou accès refusé.', 403);
        }

        $this->imageManager->cleanupMissingFiles($productId);

        $maxPhotos = 5;
        $currentCount = $this->photoModel->where('product_id', $productId)->countAllResults();
        $files = $this->request->getFileMultiple('photos');
        
        if ($files && ($currentCount + count($files)) > $maxPhotos) {
            return $this->responseOrFail("Limite atteinte : $maxPhotos photos max.", 400);
        }

        $result = $this->imageManager->processUploads($productId, $files);
        
        $uploadedData = $result['uploaded'];
        $errors       = $result['errors'];

        //Mise à jour du statut du produit si nécessaire
        if (!empty($uploadedData)) {
            if (in_array($product->product_status, [STATUS_APPROVED, STATUS_REFUSED])) {
                $product->product_status = STATUS_PENDING;
                $product->refusal_reason = null;
                $this->productModel->save($product);
            }
        }

        // Réponses AJAX ou redirection classique
        if ($this->request->isAJAX()) {
            if (!empty($errors) && empty($uploadedData)) {
                 return $this->response->setJSON(['errors' => $errors])->setStatusCode(400);
            }

            // Upload partiel
            if (!empty($errors)) {
                 return $this->response->setJSON([
                    'message' => 'Upload partiel',
                    'uploaded' => $uploadedData,
                    'errors' => $errors
                ])->setStatusCode(207);
            }

            return $this->response->setJSON([
                'message'  => 'Photos uploadées avec succès',
                'uploaded' => $uploadedData
            ]);
        }
        
        if (!empty($errors)) {
            return redirect()->back()->with('error', implode('<br>', $errors));
        }
        return redirect()->to("seller/products/$productId/edit")->with('message', count($uploadedData) . " photos ajoutées.");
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

        return redirect()->to("seller/products/" . $photo['product_id'] . "/edit")->with('message', 'Photo supprimée.');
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
        
        return redirect()->to("seller/products/$productId/edit")->with('message', 'Galerie réinitialisée.');
    }

}
