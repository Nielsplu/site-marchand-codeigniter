<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;

class Orders extends SellerBaseController
{
    // Modèle pour les items de commande
    public function index()
    {
        $userId = $this->getSellerId();

        $totalTurnover = $this->orderItemModel->getSellerTurnover($userId);
        $totalOrders   = $this->orderItemModel->getSellerTotalOrders($userId);

        $pagedOrders = $this->orderItemModel->getSellerOrders($userId, 10);
        $pager       = $this->orderItemModel->pager;

        $orderIds = [];
        foreach($pagedOrders as $po) {
            $orderIds[] = $po->id;
        }

        $orders = [];

        if (!empty($orderIds)) {
            
            $sales = $this->orderItemModel->getItemsForOrders($userId, $orderIds);

            foreach ($sales as $sale) {
                $orderId = $sale->order_id;
                

                if (!isset($orders[$orderId])) {
                    $orders[$orderId] = [
                        'info'  => $sale, 
                        'items' => []    
                    ];
                }
                
                $orders[$orderId]['items'][] = $sale;
            }
        }

        return view('seller/orders/index', [
            'orders' => $orders,
            'pager'  => $pager,
            'stats'  => [
                'turnover' => $totalTurnover,
                'count'    => $totalOrders
            ]
        ]);
    }

    // Affiche les détails d'une commande
    public function show($id = null)
    {
        $userId = $this->getSellerId();

        // Récupère les items de CETTE commande pour CE vendeur
        $items = $this->orderItemModel->getItemsForOrders($userId, [$id]);

        if (empty($items)) {
            return redirect()->to('seller/orders')->with('error', 'Commande introuvable.');
        }

        $order = [
            'info'  => $items[0],
            'items' => $items
        ];

        return view('seller/orders/show', ['order' => $order]);
    }

    // Marque une commande comme expédiée
    public function ship($id)
    {
        $userId = $this->getSellerId();
        
        $items = $this->orderItemModel->getItemsForOrders($userId, [$id]);
        
        if (empty($items)) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }
        
        $orderModel = new \App\Models\OrderModel();
        
        // On check si la commande n'est pas déjà annulée
        $currentOrder = $orderModel->find($id);
        if ($currentOrder->status === ORDER_CANCELLED) {
             return redirect()->back()->with('error', 'Impossible d\'expédier une commande annulée.');
        }

        $orderModel->update($id, ['status' => ORDER_SHIPPED]);
        
        return redirect()->back()->with('message', 'Commande marquée comme expédiée.');
    }
}