<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;
use App\Models\VendeurModel;

class Utilisateurs extends BaseController
{
    protected $userModel;
    protected $vendeurModel; 

    public function __construct()
    {
        $this->userModel = new UtilisateurModel();
        $this->vendeurModel = new VendeurModel();
    }

    //Liste des  vendeurs en attente
    public function index()
    {
        $data = [
            'titre' => 'Gestion des Vendeurs',
            'vendeursEnAttente' => $this->vendeurModel->getVendeursEnAttente(),
            'tousLesUtilisateurs' => $this->userModel->asObject('stdClass')->orderBy('date_inscription', 'DESC')->paginate(20),
            'pager' => $this->userModel->pager
        ];

        return view('admin/utilisateurs/index', $data);
    }

    public function approveVendor($id)
    {
        try {
            $this->vendeurModel->validerVendeur($id);
            return redirect()->to('admin/users')->with('success', 'Le compte vendeur a été validé.');
        } catch (\Exception $e) {
            return redirect()->to('admin/users')->with('error', 'Erreur lors de la validation.');
        }
    }

    //Refuser un vendeur avec motif
    public function rejectVendor($id)
    {
        if ($this->request->getMethod() === 'post') {
            
            $reason = $this->request->getPost('motif');
            $reason = trim((string)$reason); 

            if (empty($reason)) {
                $reason = "Votre dossier ne correspond pas aux critères d'éligibilité.";
            } 
            elseif (strlen($reason) < 5) {
                return redirect()->back()->with('error', 'Le motif est trop court.');
            }

            try {
                $this->vendeurModel->refuserVendeur($id, $reason);
                
                $displayReason = (strlen($reason) > 30) ? substr($reason, 0, 30) . '...' : $reason;
                
                return redirect()->back()->with('warning', 'Compte refusé. Motif : "' . $displayReason . '"');
            
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Erreur technique lors du refus.');
            }
        }

        return redirect()->back()->with('error', 'Action non autorisée.');
    }

    //Suppression utilisateur en soft delete
    public function delete($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->back()->with('error', 'Utilisateur introuvable.');
        }

        try {
            if ($this->vendeurModel->find($id)) {
                $this->vendeurModel->delete($id);
            }

            $this->userModel->delete($id);
            
            return redirect()->back()->with('success', 'Utilisateur supprimé (archivé).');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Impossible de supprimer : ' . $e->getMessage());
        }
    }
}