<?php

namespace App\Controllers\Admin;

class Dashboard extends AdminBaseController
{
    public function index()
    {
        $nbProduits = $this->adminData['nbProduitsAttente'];
        $nbVendeurs = $this->adminData['nbVendeursAttente'];

        $lienModeration = site_url('admin/produits');
        if ($nbProduits == 0 && $nbVendeurs > 0) {
            $lienModeration = site_url('admin/utilisateurs');
        }

        $derniersInscrits = $this->userModel->asObject('stdClass')->orderBy('date_inscription', 'DESC')->findAll(5);
        $dernieresCommandes = $this->commandeModel->asObject('stdClass')->getRecentOrders(5);

        $data = array_merge($this->adminData, [
            'titre'              => 'Tableau de Bord',
            'nbUtilisateurs'     => $this->userModel->countAll(),
            'nbCommandes'        => $this->commandeModel->countValidOrders(),
            'chiffreAffaires'    => $this->commandeModel->getTotalSales(),
            'derniersInscrits'   => $derniersInscrits,
            'dernieresCommandes' => $dernieresCommandes,
            'lienModeration'     => $lienModeration
        ]);

        return view('admin/dashboard', $data);
    }
}