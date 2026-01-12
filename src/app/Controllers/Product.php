<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ProductPhotoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Product extends BaseController
{
    public function index($id = null)
    {
        if (!$id) {
            return redirect()->to('catalog');
        }

        $productModel = new ProductModel();
        
        $product = $productModel->getProductDetails($id);
                    
        if (!$product) {
            throw PageNotFoundException::forPageNotFound('Produit introuvable');
        }
        
        // Récupérer toutes les photos
        $photoModel = new ProductPhotoModel();
        $photos = $photoModel->getPhotosByProduct($product->id);
        
        // Produits similaires (même catégorie)
        $similarProducts = $productModel->getSimilarProducts($product->category_id, $product->id);

        $data = [
            'product' => $product,
            'photos' => $photos,
            'similarProducts' => $similarProducts
        ];

        return view('ficheProduit', $data);
    }
}
