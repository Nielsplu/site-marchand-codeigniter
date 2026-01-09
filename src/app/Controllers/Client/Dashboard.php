<?php

namespace App\Controllers\Client;

class Dashboard extends ClientBaseController
{
    public function index()
    {
        $userId = $this->getUserId();
        
        $data = array_merge($this->clientData, [
            'recentOrders' => $this->orderModel->getUserOrders($userId, 5),
            'totalOrders'  => $this->orderModel->countUserOrders($userId),
            'rejectedReviews' => $this->reviewModel->where('customer_id', $userId)->where('moderation_status', 'REFUSED')->findAll(),
        ]);

        return view('client/dashboard', $data);
    }
}
