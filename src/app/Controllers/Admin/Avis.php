<?php

namespace App\Controllers\Admin;

class Avis extends AdminBaseController
{
    public function index()
    {
        $filter = $this->request->getGet('filtre');

        $data = array_merge($this->adminData, [
            'title'         => 'Gestion des Avis',
            'reviews'       => $this->avisModel->getReviewsByFilter($filter, 10),
            'pager'         => $this->avisModel->pager,
            'currentFilter' => $filter,
            'criticalCount' => $this->avisModel->countCriticalReviews(),
        ]);

        return view('admin/avis/index', $data);
    }

    public function changeStatus($id, $newStatus)
    {
        if (in_array($newStatus, ['PUBLIE', 'REFUSE'])) {
            $this->avisModel->moderateReview($id, $newStatus);
            return redirect()->back()->with('success', 'Statut mis à jour.');
        }
        return redirect()->back()->with('error', 'Statut invalide.');
    }

    public function delete($id)
    {
        $this->avisModel->delete($id);
        return redirect()->back()->with('success', 'Avis supprimé définitivement.');
    }
}