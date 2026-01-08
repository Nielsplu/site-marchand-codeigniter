<?php

namespace App\Controllers;

class Catalog extends BaseController
{
    protected $productModel;
    protected $categoryModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->productModel = new \App\Models\ProductModel();
        $this->categoryModel = new \App\Models\CategoryModel();
    }

    public function index()
    {
        $data = [
            'products' => $this->productModel->paginate(12),
            'pager' => $this->productModel->pager,
            'categories' => $this->categoryModel->findAll()
        ];
        return view('catalog/index', $data);
    }

    public function detail($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('catalog/detail', ['product' => $product]);
    }

    public function search()
    {
        $query = $this->request->getGet('q');
        // Implement search logic here
        $data = [
            'products' => $this->productModel->like('name', $query)->orLike('description', $query)->paginate(12),
            'pager' => $this->productModel->pager,
            'searchQuery' => $query
        ];
        return view('catalog/index', $data);
    }
}
