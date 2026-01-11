<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class Catalog extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();

        // Récupération des filtres
        $filters = [
            'search'     => $this->request->getGet('search'),
            'categories' => $this->request->getGet('cat'),
            'materials'  => $this->request->getGet('mat'),
            'price_max'  => $this->request->getGet('price_max'),
            'sort'       => $this->request->getGet('sort')
        ];

        $data = [
            'products' => $productModel->filterProducts($filters, 12),
            'pager' => $productModel->pager,
            'categories' => $categoryModel->findAll(),
            'materials' => $productModel->getUniqueMaterials(),
            'searchTerm' => $filters['search'],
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
