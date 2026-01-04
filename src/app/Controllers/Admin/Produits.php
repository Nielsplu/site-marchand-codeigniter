<?php

namespace App\Controllers\Admin;

class Produits extends AdminBaseController
{
    public function index()
    {
        $data = array_merge($this->adminData, [
            'titre'             => 'Modération Produits',
            'produitsEnAttente' => $this->produitModel->getPendingProductsPaginated(5),
            'tousLesProduits'   => $this->produitModel->getAllProductsPaginated(10),
            'pager'             => $this->produitModel->pager,
        ]);

        return view('admin/produits/index', $data);
    }

    public function approve($id)
    {
        if (!$this->produitModel->find($id)) {
            return redirect()->back()->with('error', 'Produit introuvable.');
        }
        $this->produitModel->validerProduit($id);
        return redirect()->to('admin/produits')->with('success', "Produit validé et mis en ligne.");
    }

    public function reject($id)
    {
        $reason = trim((string)$this->request->getVar('motif'));

        if (!$this->produitModel->find($id)) {
            return redirect()->back()->with('error', 'Produit introuvable.');
        }

        if ($reason === '') {
            $reason = "Non conforme à la charte.";
        }

        try {
            $this->produitModel->refuserProduit($id, $reason);
            return redirect()->back()->with('warning', 'Produit refusé (Motif : ' . $reason . ')');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur SQL : ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        if ($this->produitModel->find($id)) {
            $this->produitModel->delete($id);
            return redirect()->back()->with('success', 'Produit supprimé.');
        }
        return redirect()->back()->with('error', 'Produit introuvable.');
    }
}