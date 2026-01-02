<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AvisModel;
use App\Models\ProduitModel;
use App\Models\VendeurModel;

class Avis extends BaseController
{
    protected $avisModel;
    protected $produitModel;
    protected $vendeurModel;

    public function __construct()
    {
        $this->avisModel    = new AvisModel();
        $this->produitModel = new ProduitModel();
        $this->vendeurModel = new VendeurModel();
    }

    public function index()
    {
        $filter = $this->request->getGet('filtre');

        $data = [
            'title'         => 'Gestion des Avis',
            
            'reviews'       => $this->avisModel->getReviewsByFilter($filter, 10),
            'pager'         => $this->avisModel->pager,
            
            'currentFilter' => $filter,
            
            'criticalCount' => $this->avisModel->countCriticalReviews(),
            
            'nbProduitsAttente' => $this->produitModel->countProduitsEnAttente(),
            'nbVendeursAttente' => $this->vendeurModel->countVendeursEnAttente(),
        ];

        return view('admin/avis/index', $data);
    }
    // Change le statut de modération d'un avis
    public function changeStatus($id, $newStatus)
    {
        if (in_array($newStatus, ['PUBLIE', 'REFUSE'])) {
            $this->avisModel->moderateReview($id, $newStatus);
            return redirect()->back()->with('success', 'Statut mis à jour.');
        }
        return redirect()->back()->with('error', 'Statut invalide.');
    }

    // Supprime définitivement un avis
    public function delete($id)
    {
        $this->avisModel->delete($id);
        return redirect()->back()->with('success', 'Avis supprimé définitivement.');
    }
}