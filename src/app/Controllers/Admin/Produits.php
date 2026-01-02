<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProduitModel;
use App\Models\VendeurModel;

class Produits extends BaseController
{
    protected $produitModel;

    public function __construct()
    {
        $this->produitModel = new ProduitModel();
        $this->vendeurModel = new VendeurModel();
    }

    // Liste des produits
    public function index()
    {
        $data = [
            'titre' => 'Modération Produits',
            
            
            'produitsEnAttente' => $this->produitModel->getPendingProductsPaginated(5),
            'tousLesProduits'   => $this->produitModel->getAllProductsPaginated(10),


            'pager'             => $this->produitModel->pager,
            'nbVendeursAttente' => $this->vendeurModel->countVendeursEnAttente(),
            'nbProduitsAttente' => $this->produitModel->countProduitsEnAttente(),
        ];

        return view('admin/produits/index', $data);
    }

    // Valide le produit
    public function approve($id) {
        if (!$this->produitModel->find($id)) {
            return redirect()->back()->with('error', 'Produit introuvable.');
        }
        $this->produitModel->validerProduit($id);
        return redirect()->to('admin/produits')->with('success', "Produit validé et mis en ligne.");
    }

    // Refuse le produit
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