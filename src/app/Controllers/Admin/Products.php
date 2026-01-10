<?php

namespace App\Controllers\Admin;

use Exception;

class Products extends AdminBaseController
{
    // Affichage de la liste des produits en attente de modération
    public function index()
    {
        $data = array_merge($this->adminData, [
            'title'                => 'Modération des Produits',
            'pendingProducts'      => $this->productModel->getPendingProductsPaginated(5),
            'allProducts'          => $this->productModel->getAllProductsPaginated(10),
            'pager'                => $this->productModel->pager,
            'pendingProductsCount' => $this->productModel->countPendingProducts()
        ]);

        return view('admin/products/index', $data);
    }

    // Approuver un produit
    public function approve($id)
    {
        if (!$this->productModel->find($id)) {
            return redirect()->back()->with('error', 'Produit introuvable.');
        }
        
        $this->productModel->validateProduct($id);
        
        return redirect()->to('admin/products')->with('success', "Produit validé et mis en ligne.");
    }

    // Rejeter un produit avec une raison
    public function reject($id)
    {
        $reason = trim((string)$this->request->getPost('reason'));

        if (!$this->productModel->find($id)) {
            return redirect()->back()->with('error', 'Produit introuvable.');
        }

        if ($reason === '') {
            $reason = "Ne respecte pas la charte.";
        }

        try {
            $this->productModel->rejectProduct($id, $reason);
            return redirect()->back()->with('warning', 'Produit refusé (Raison : ' . $reason . ')');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Erreur SQL : ' . $e->getMessage());
        }
    }

    // Suppression d'un produit
    public function delete($id)
    {
        if ($this->productModel->find($id)) {
            $this->productModel->delete($id);
            return redirect()->back()->with('success', 'Produit supprimé.');
        }
        return redirect()->back()->with('error', 'Produit introuvable.');
    }
}