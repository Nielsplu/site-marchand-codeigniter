<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\CartItemModel;
use App\Models\OrderModel;


class Checkout extends BaseController
{
    protected $cartModel;
    protected $cartItemModel;
    protected $orderModel;
    protected $orderItemModel;
    protected $userId;

    public function __construct()
    {
        $this->cartModel = new CartModel();
        $this->cartItemModel = new CartItemModel();
        $this->orderModel = new OrderModel();
        $this->orderItemModel = model('OrderItemModel'); 

        // Logique utilisateur identique au contrôleur Cart
        $db = \Config\Database::connect();
        $customer = $db->table('customers')->select('user_id')->limit(1)->get()->getRow();
        
        $this->userId = $customer ? $customer->user_id : 1;
    }

    public function index()
    {
        $cart = $this->cartModel->getActiveCart($this->userId);
        $items = $this->cartModel->getCartItems($cart->id);

        if (empty($items)) {
            return redirect()->to('cart');
        }

        return view('checkout', ['cart' => $cart, 'items' => $items]);
    }

    public function process()
    {
        $cart = $this->cartModel->getActiveCart($this->userId);
        $items = $this->cartModel->getCartItems($cart->id);

        if (empty($items)) {
            return redirect()->to('cart');
        }

        // Validation des champs du formulaire
        $rules = [
            'address'     => 'required|min_length[5]',
            'city'        => 'required|min_length[2]',
            'zip'         => 'required|min_length[4]',
            'card_number' => 'required|exact_length[16]|numeric',
            'card_expiry' => 'required|regex_match[/^\d{2}\/\d{2}$/]',
            'card_cvc'    => 'required|exact_length[3]|numeric',
        ];

        if (! $this->validate($rules)) {
            return view('checkout', [
                'cart' => $cart, 
                'items' => $items,
                'validation' => $this->validator
            ]);
        }
        
        // Création de la commande
        $orderData = [
            'customer_id' => $this->userId,
            'status'      => 'PAID', // Défini dans Constants.php
            'total_ttc'   => $cart->total,
            'shipping_fees' => 0,
            'delivery_method' => 'Standard',
            'delivery_street' => $this->request->getPost('address'),
            'delivery_postal_code' => $this->request->getPost('zip'),
            'delivery_city' => $this->request->getPost('city'),
            'delivery_country' => 'France',
        ];
        
        $orderId = $this->orderModel->insert($orderData);
        
        if (!$orderId) {
             return redirect()->back()->withInput()->with('error', 'Erreur lors de la création de la commande');
        }

        // Transfert des articles du panier vers la commande
        $db = \Config\Database::connect();
        $builder = $db->table('order_items');

        foreach ($items as $item) {
            $builder->insert([
                'order_id'   => $orderId,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'unit_price' => $item->price
            ]);
        }

        // Vidage du panier après validation
        $this->cartModel->emptyCart($cart->id);

        return view('order_success');
    }
}
