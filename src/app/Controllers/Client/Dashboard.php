<?php

namespace App\Controllers\Client;

class Dashboard extends ClientBaseController
{
    // Affichage du tableau de bord client
    public function index()
    {
        $userId = $this->getUserId();
    
        $data = array_merge($this->clientData, [
            'recentOrders' => $this->orderModel->getUserOrders($userId, 5),
            'totalOrders'  => $this->orderModel->countUserOrders($userId),
            'publishedReviewsCount' => $this->reviewModel->countPublishedReviewsForUser($userId),
        ]);

        return view('client/dashboard', $data);
    }
}