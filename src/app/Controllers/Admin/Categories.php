<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategorieModel;
use App\Models\VendeurModel;
use App\Models\ProduitModel;
use App\Entities\Categorie;

class Categories extends BaseController
{
    protected $categorieModel; 
    protected $vendeurModel;
    protected $produitModel;

    public function __construct()
    {
        $this->categorieModel = new CategorieModel();
        $this->vendeurModel   = new VendeurModel();
        $this->produitModel   = new ProduitModel();
    }
    
    // Affiche la liste des catégories
    public function index()
    {
        $data = [
            'titre'             => 'Gestion des Catégories',
            'categories'        => $this->categorieModel->orderBy('nom', 'ASC')->paginate(10),
            'pager'             => $this->categorieModel->pager,
            'nbVendeursAttente' => $this->vendeurModel->countVendeursEnAttente(),
            'nbProduitsAttente' => $this->produitModel->countProduitsEnAttente(),
        ];

        return view('admin/categories/index', $data);
    }

    // Affiche le formulaire pour créer une nouvelle catégorie
    public function create()
    {
        $data = [
            'titre' => 'Nouvelle Catégorie',
            'category' => new Categorie(),
            'action' => 'create' 
        ];
        return view('admin/categories/form', $data);
    }

    // Affiche le formulaire pour modifier une catégorie existante
    public function edit($id)
    {
        $category = $this->categorieModel->find($id);

        if (!$category) {
            return redirect()->to('admin/categories')->with('error', 'Catégorie introuvable.');
        }

        $data = [
            'titre' => 'Modifier la catégorie : ' . $category->nom,
            'category' => $category,
            'action' => 'edit'
        ];
        return view('admin/categories/form', $data);
    }

    // Sauvegarde (Création ou Mise à jour)
    public function update()
    {
        $id = $this->request->getPost('id_categorie');
        $category = new Categorie($this->request->getPost());

        if (!empty($id)) {
            $category->id_categorie = $id;
        }

        if ($this->categorieModel->save($category)) {
            $message = empty($id) ? 'Catégorie créée avec succès.' : 'Catégorie mise à jour.';
            return redirect()->to('admin/categories')->with('success', $message);
        } else {
            return redirect()->back()->withInput()->with('errors', $this->categorieModel->errors());
        }
    }

    // Supprime une catégorie
    public function delete($id)
    {
        $category = $this->categorieModel->find($id);
        
        if ($category) {
            try {
                $this->categorieModel->delete($id);
                return redirect()->back()->with('success', 'Catégorie supprimée.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Impossible de supprimer cette catégorie.');
            }
        }

        return redirect()->back()->with('error', 'Catégorie introuvable.');
    }
}