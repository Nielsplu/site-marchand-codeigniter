<?php

namespace App\Cells;

use App\Models\CartModel;
use App\Models\CartItemModel;

class CartBadge
{
    public function show()
    {
        $db = \Config\Database::connect();
        
        // Tentative de récupération d'un utilisateur existant sans en créer
        $userId = null;
        $customer = $db->table('customers')->select('user_id')->limit(1)->get()->getRow();

        if ($customer) {
            $userId = $customer->user_id;
        } else {
            // Pas d'utilisateur : badge à 0
            return '<span class="badge-count">0</span>';
        }

        $cartModel = new CartModel();
        $cartItemModel = new CartItemModel();
        
        // Récupération du panier
        $cart = $cartModel->getActiveCart($userId);
        
        $count = $cartItemModel->getTotalItemsCount($cart->id);

        return '<span class="badge-count">' . $count . '</span>';
    }
}
