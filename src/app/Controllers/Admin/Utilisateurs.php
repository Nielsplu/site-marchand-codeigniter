<?php

namespace App\Controllers\Admin;

class Utilisateurs extends AdminBaseController
{
    public function index()
    {
        $roleFilter = $this->request->getGet('role');

        $data = array_merge($this->adminData, [
            'titre'               => 'Gestion des Utilisateurs',
            'vendeursEnAttente'   => $this->vendeurModel->getVendeursEnAttente(5), 
            'tousLesUtilisateurs' => $this->userModel->getAllUtilisateursPaginated(10, $roleFilter),
            'pagerVendeurs'       => $this->vendeurModel->pager, 
            'pagerUsers'          => $this->userModel->pager,
            'roleActuel'          => $roleFilter 
        ]);

        return view('admin/utilisateurs/index', $data);
    }

    public function approveSeller($id)
    {
        try {
            $this->vendeurModel->validerVendeur($id);
            return redirect()->to('admin/utilisateurs')->with('success', 'Le compte vendeur a été validé.');
        } catch (\Exception $e) {
            return redirect()->to('admin/utilisateurs')->with('error', 'Erreur lors de la validation.');
        }
    }
 
    public function refuseSeller($id)
    {
        $reason = trim((string)$this->request->getVar('motif'));

        if (empty($reason)) {
            $reason = "Dossier incomplet ou non conforme.";
        }

        try {
            $this->vendeurModel->refuserVendeur($id, $reason);
            return redirect()->back()->with('warning', 'Compte refusé (Motif : ' . $reason . ')');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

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
            
            return redirect()->back()->with('success', 'Utilisateur supprimé.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Impossible de supprimer.');
        }
    }
}