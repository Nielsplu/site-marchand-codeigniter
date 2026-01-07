<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Catalog extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();

        // Récupération des filtres
        $filters = [
            'categories' => $this->request->getGet('cat'),
            'materials'  => $this->request->getGet('mat'),
            'price_max'  => $this->request->getGet('price_max'),
            'sort'       => $this->request->getGet('sort')
        ];

        $data = [
            'products' => $productModel->filterProducts($filters, 12),
            'pager' => $productModel->pager,
            'selectedCategories' => $filters['categories'] ?? [],
            'selectedMaterials' => $filters['materials'] ?? [],
            'selectedPriceMax' => $filters['price_max'] ?? 2000,
            'selectedSort' => $filters['sort'] ?? 'nouveautes'
        ];

        return view('catalogue', $data);
    }

    public function search()
    {
        $term = $this->request->getGet('q');
        $productModel = new ProductModel();
        
        $data = [
            'products' => $productModel->search($term ?? '', 12),
            'pager' => $productModel->pager,
            'searchTerm' => $term
        ];
        
        return view('catalogue', $data);
    }
}
