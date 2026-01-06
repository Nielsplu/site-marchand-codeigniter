<?php

namespace App\Controllers\Admin;

use CodeIgniter\Exceptions\PageNotFoundException;

class Commandes extends AdminBaseController
{
    public function index()
    {
        $filtreStatut = $this->request->getGet('statut');

        $data = array_merge($this->adminData, [
            'titre'         => 'Gestion des Commandes',
            'commandes'     => $this->commandeModel->getAllOrdersWithClient(10, $filtreStatut),
            'pager'         => $this->commandeModel->pager,
            'montantGlobal' => $this->commandeModel->getGlobalTotalAmount(),
            'listeStatuts'  => $this->commandeModel->getStatutCommandes(),
            'statutActuel'  => $filtreStatut,
        ]);

        return view('admin/commandes/index', $data);
    }

    public function detail($id)
    {
        $commande = $this->commandeModel->getCommandeAvecIdentite($id);

        if (!$commande) {
            throw PageNotFoundException::forPageNotFound("La commande #$id est introuvable.");
        }

        $data = array_merge($this->adminData, [
            'titre'    => 'Détail de la Commande ' . $commande->reference,
            'commande' => $commande,
        ]);

        return view('admin/commandes/detail', $data);
    }
}