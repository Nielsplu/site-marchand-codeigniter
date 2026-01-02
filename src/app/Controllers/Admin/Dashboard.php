<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;
use App\Models\VendeurModel;
use App\Models\ProduitModel;
use App\Models\CommandeModel;

class Dashboard extends BaseController
{
    protected $userModel;
    protected $vendeurModel;
    protected $produitModel;
    protected $commandeModel;

    public function __construct()
    {
        $this->userModel     = new UtilisateurModel();
        $this->vendeurModel  = new VendeurModel();
        $this->produitModel  = new ProduitModel();
        $this->commandeModel = new CommandeModel();
    }

    public function index()
    {
        
        $nbVendeursAttente = $this->vendeurModel->countVendeursEnAttente();
        $nbProduitsAttente = $this->produitModel->countProduitsEnAttente();
        
        $lienModeration = site_url('admin/produits'); 

        if ($nbProduitsAttente == 0 && $nbVendeursAttente > 0) {
            $lienModeration = site_url('admin/utilisateurs');
        }

        $derniersInscrits = $this->userModel->asObject('stdClass')->orderBy('date_inscription', 'DESC')->findAll(5);
        $dernieresCommandes = $this->commandeModel->asObject('stdClass')->getRecentOrders(5);

        foreach ($derniersInscrits as $user) {
            if (isset($user->date_inscription) && $user->date_inscription === '-') {
                $user->date_inscription = null; 
            }
        }
        foreach ($dernieresCommandes as $cmd) {
            if (isset($cmd->date_commande) && $cmd->date_commande === '-') {
                $cmd->date_commande = null;
            }
        }

        $data = [
            'titre'              => 'Tableau de Bord',
            'nbUtilisateurs'     => $this->userModel->countAll(),
            'nbVendeursAttente'  => $nbVendeursAttente,
            'nbProduitsAttente'  => $nbProduitsAttente,
            'nbCommandes'        => $this->commandeModel->countValidOrders(), 
            'chiffreAffaires'    => $this->commandeModel->getTotalSales(),
            'derniersInscrits'   => $derniersInscrits,
            'dernieresCommandes' => $dernieresCommandes,
            'lienModeration'     => $lienModeration 
        ];
        return view('admin/dashboard', $data);
    }


    public function allOrders()
    {
        $data = [
            'titre'         => 'Gestion des Commandes',
            'commandes'     => $this->commandeModel->asObject('stdClass')->getAllOrdersWithClient(15),
            'pager'         => $this->commandeModel->pager,
            'montantGlobal' => $this->commandeModel->getGlobalTotalAmount(),
        ];

        return view('admin/commandes/index', $data);
    }

    public function orderDetail($id)
    {
        $commande = $this->commandeModel->asObject('stdClass')->getCommandeAvecIdentite((int)$id);

        if (!$commande) {
            return redirect()->to('admin/commandes')->with('error', 'Commande introuvable.');
        }

        $data = [
            'titre'    => 'Détail Commande #' . $commande->reference,
            'commande' => $commande
        ];

        return view('admin/commandes/detail', $data);
    }
}