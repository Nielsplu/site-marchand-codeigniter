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

        // Vérification ultime des stocks avant validation
        $productModel = model('App\Models\ProductModel');
        foreach ($items as $item) {
            if (!$productModel->hasSufficientStock($item->product_id, $item->quantity)) {
                return redirect()->to('cart')->with('error', "Stock insuffisant pour l'article : " . $item->title);
            }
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
        
        // Données de la commande
        $orderData = [
            'customer_id' => $this->userId,
            'status'      => defined('ORDER_PAID') ? ORDER_PAID : 'PAID',
            'total_ttc'   => $cart->total,
            'shipping_fees' => 0,
            'delivery_method' => 'Standard',
            'delivery_street' => $this->request->getPost('address'),
            'delivery_postal_code' => $this->request->getPost('zip'),
            'delivery_city' => $this->request->getPost('city'),
            'delivery_country' => 'France',
        ];
        
        // Création de la commande via le modèle (gère transaction + stocks + vidage panier)
        $orderId = $this->orderModel->createOrderFromCart($this->userId, $orderData, $cart, $items);
        
        if (!$orderId) {
             return redirect()->back()->withInput()->with('error', 'Erreur lors de la création de la commande');
        }

        return view('order_success');
    }
}
