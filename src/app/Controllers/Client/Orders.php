<?php

namespace App\Controllers\Client;

class Orders extends ClientBaseController
{
    // Liste des commandes
    public function index()
    {
        $userId = $this->getUserId();

        // Utilisation magique de orderModel
        $orders = $this->orderModel->getPaginatedOrdersForClient($userId, 10);

        $data = array_merge($this->clientData, [
            'orders' => $orders,
            'pager'  => $this->orderModel->pager,
        ]);

        return view('client/orders/index', $data);
    }

    // Détail d'une commande
    public function show($id = null)
    {
        $userId = $this->getUserId();
        $order = $this->orderModel->find($id);

        if (!$order || $order->customer_id !== $userId) {
            return redirect()->to('client/orders')->with('error', 'Commande introuvable.');
        }

        // Utilisation magique de orderItemModel
        $items = $this->orderItemModel->getPaginatedOrderItems($id, 10);

        $data = array_merge($this->clientData, [
            'order' => $order,
            'items' => $items,
            'pager' => $this->orderItemModel->pager
        ]);
        
        return view('client/orders/show', $data);
    }
}