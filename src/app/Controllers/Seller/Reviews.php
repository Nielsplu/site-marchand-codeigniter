<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\ReviewModel;

class Reviews extends SellerBaseController
{
    // Modèle pour les avis
    public function index()
    {
        $userId = $this->getSellerId();
        $sort = $this->request->getGet('sort') ?? 'date_desc';

        $stats = $this->reviewModel->getSellerGlobalStats($userId);

        $reviews = $this->reviewModel->getSellerReviews($userId, 10, $sort);

        return view('seller/reviews/index', [
            'reviews'     => $reviews,
            'pager'       => $this->reviewModel->pager,
            'stats'       => $stats,
            'currentSort' => $sort
        ]);
    }
}
