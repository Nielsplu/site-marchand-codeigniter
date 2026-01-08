<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\ReviewModel;

class Reviews extends SellerBaseController
{
    public function index()
    {
        $userId = $this->getSellerId();

        // Stats recuperees depuis le model
        $stats = $this->reviewModel->getSellerGlobalStats($userId);

        // Recupere les avis lies aux produits du vendeur depuis le model
        $reviews = $this->reviewModel->getSellerReviews($userId, 10);

        return view('seller/reviews/index', [
            'reviews' => $reviews,
            'pager'   => $this->reviewModel->pager,
            'stats'   => $stats
        ]);
    }
}
