<?php

namespace App\Controllers\Client;

class Orders extends ClientBaseController
{
    public function index()
    {
        $userId = $this->getUserId();

        $orders = $this->orderModel->getPaginatedOrdersForClient($userId, 10);

        $data = array_merge($this->clientData, [
            'orders' => $orders,
            'pager'  => $this->orderModel->pager,
        ]);

        return view('client/orders/index', $data);
    }

    public function show($id = null)
    {
        $userId = $this->getUserId();
        $order = $this->orderModel->find($id);

        if (!$order || $order->customer_id !== $userId) {
            return redirect()->to('client/orders')->with('error', 'Commande introuvable.');
        }

        $items = $this->orderItemModel->getOrderItems($id);

        $data = array_merge($this->clientData, [
            'order' => $order,
            'items' => $items
        ]);
        
        return view('client/orders/show', $data);
    }
}
