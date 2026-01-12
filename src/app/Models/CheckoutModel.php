<?php

namespace App\Models;

use CodeIgniter\Model;

class CheckoutModel
{
    protected $cartModel;
    protected $orderModel;
    protected $db;

    public function __construct()
    {
        $this->cartModel = new CartModel();
        $this->orderModel = new OrderModel();
        $this->db = \Config\Database::connect();
    }

    /**
     * Récupère l'ID utilisateur (logique temporaire basée sur le premier client)
     */
    public function getUserId()
    {
        $customer = $this->db->table('customers')->select('user_id')->limit(1)->get()->getRow();
        return $customer ? $customer->user_id : 1;
    }

    /**
     * Récupère le panier actif et ses articles pour un utilisateur
     */
    public function getCartData($userId)
    {
        $cart = $this->cartModel->getActiveCart($userId);
        
        if (!$cart) {
            return null;
        }

        $items = $this->cartModel->getCartItems($cart->id);

        return [
            'cart' => $cart,
            'items' => $items
        ];
    }

    /**
     * Traite la commande à partir du panier actif
     */
    public function processOrder($userId, $shippingDetails)
    {
        $cartData = $this->getCartData($userId);

        if (!$cartData || empty($cartData['items'])) {
            return false;
        }

        $cart = $cartData['cart'];
        $items = $cartData['items'];

        $orderData = [
            'customer_id' => $userId,
            'status'      => defined('ORDER_PAID') ? ORDER_PAID : 'PAID',
            'total_ttc'   => $cart->total,
            'shipping_fees' => 0,
            'delivery_method' => 'Standard',
            'delivery_street' => $shippingDetails['address'],
            'delivery_postal_code' => $shippingDetails['zip'],
            'delivery_city' => $shippingDetails['city'],
            'delivery_country' => 'France',
        ];

        return $this->orderModel->createOrderFromCart($userId, $orderData, $cart, $items);
    }
}
