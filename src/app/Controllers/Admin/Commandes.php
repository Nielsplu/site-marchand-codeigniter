<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommandeModel;
use App\Models\ProduitModel; 
use App\Models\VendeurModel;

class Commandes extends BaseController
{
    protected $commandeModel;
    protected $produitModel;
    protected $vendeurModel;

    public function __construct()
    {
        $this->commandeModel = new CommandeModel();
        $this->produitModel  = new ProduitModel(); 
        $this->vendeurModel  = new VendeurModel();
    }

    public function index()
    {
        $filtreStatut = $this->request->getGet('statut');

        $data = [
            'titre' => 'Gestion des Commandes',
            
            'commandes' => $this->commandeModel->getAllOrdersWithClient(10, $filtreStatut),
            
            'pager' => $this->commandeModel->pager,
            'montantGlobal' => $this->commandeModel->getGlobalTotalAmount(),
            'listeStatuts' => $this->commandeModel->getStatutCommandes(),
            
            'statutActuel' => $filtreStatut, 
            
            'nbProduitsAttente' => $this->produitModel->countProduitsEnAttente(),
            'nbVendeursAttente' => $this->vendeurModel->countVendeursEnAttente(),
        ];

        return view('admin/commandes/index', $data);
    }

    public function detail($id)
    {
        $commande = $this->commandeModel->getCommandeAvecIdentite($id);

        if (!$commande) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("La commande #$id est introuvable.");
        }

        $data = [
            'titre' => 'Détail de la Commande ' . $commande->reference,
            'commande' => $commande,
            
            'nbProduitsAttente' => $this->produitModel->countProduitsEnAttente(),
            'nbVendeursAttente' => $this->vendeurModel->countVendeursEnAttente(),
        ];

        return view('admin/commandes/detail', $data);
    }
    
   
}