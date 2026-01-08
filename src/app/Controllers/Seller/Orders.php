<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;

class Orders extends SellerBaseController
{
    public function index()
    {
        $userId = $this->getSellerId();

        $totalTurnover = $this->orderItemModel->getSellerTurnover($userId);
        $totalOrders   = $this->orderItemModel->getSellerTotalOrders($userId);

        $pagedOrders = $this->orderItemModel->getSellerOrders($userId, 10);
        $pager       = $this->orderItemModel->pager;

        //recupere les  id des commandes de la page actuelle
        $orderIds = [];
        foreach($pagedOrders as $po) {
            $orderIds[] = $po->id;
        }

        $orders = [];

        if (!empty($orderIds)) {
            
            $sales = $this->orderItemModel->getItemsForOrders($userId, $orderIds);

            foreach ($sales as $sale) {
                $orderId = $sale->order_id;
                
                //si commande existe pas alors on l'initialise
                if (!isset($orders[$orderId])) {
                    $orders[$orderId] = [
                        'info'  => $sale, 
                        'items' => []    
                    ];
                }
                
                // ajoute l'article a la commande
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

    public function show($id = null)
    {
        $userId = $this->getSellerId();

        // Récupère les items de CETTE commande pour CE vendeur
        $items = $this->orderItemModel->getItemsForOrders($userId, [$id]);

        if (empty($items)) {
            return redirect()->to('seller/orders')->with('error', 'Commande introuvable.');
        }

        // On restructure comme dans index
        $order = [
            'info'  => $items[0], // Infos de la commande (date, client...) prises du 1er item
            'items' => $items
        ];

        return view('seller/orders/show', ['order' => $order]);
    }

    public function ship($id)
    {
        $userId = $this->getSellerId();
        
        // Verifier si le vendeur est bien concerné par cette commande
        $items = $this->orderItemModel->getItemsForOrders($userId, [$id]);
        
        if (empty($items)) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }

        // On instancie OrderModel car on va modifier le statut global de la commande
        // Note: Dans un système marketplace réel, il faudrait un statut par ligne (item)
        // Ici on simplifie en changeant le statut global.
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