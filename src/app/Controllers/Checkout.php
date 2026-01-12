<?php

namespace App\Controllers;

use App\Models\CheckoutModel;

class Checkout extends BaseController
{
    protected $checkoutModel;
    protected $userId;

    public function __construct()
    {
        $this->checkoutModel = new CheckoutModel();
        $this->userId = $this->checkoutModel->getUserId();
    }

    public function index()
    {
        $cartData = $this->checkoutModel->getCartData($this->userId);
        
        // Sécurité : Si pas de panier, redirection
        if (!$cartData) {
            return redirect()->to('catalogue');
        }

        // Si le panier est vide
        if (empty($cartData['items'])) {
            return redirect()->to('cart');
        }

        return view('checkout', $cartData);
    }

    public function process()
    {
        // On récupère à nouveau les données pour valider l'état du panier
        $cartData = $this->checkoutModel->getCartData($this->userId);
        
        if (!$cartData) {
            return redirect()->to('catalogue');
        }

        if (empty($cartData['items'])) {
            return redirect()->to('cart');
        }

        $rules = [
            'address'     => [
                'rules'  => 'required|min_length[5]',
                'errors' => ['required' => 'L\'adresse est requise.', 'min_length' => 'L\'adresse est trop courte.']
            ],
            'city'        => [
                'rules'  => 'required|min_length[2]',
                'errors' => ['required' => 'La ville est requise.']
            ],
            'zip'         => [
                'rules'  => 'required|numeric|min_length[4]',
                'errors' => ['numeric' => 'Le code postal doit être numérique.']
            ],
            'card_number' => [
                'rules'  => 'required|regex_match[/^[0-9\s]{16,23}$/]', 
                'errors' => ['regex_match' => 'Le numéro de carte doit contenir 16 chiffres.']
            ],
            'card_expiry' => [
                'rules'  => 'required|regex_match[/^(0[1-9]|1[0-2])\/[0-9]{2}$/]',
                'errors' => ['regex_match' => 'La date d\'expiration doit être au format MM/YY (ex: 12/25).']
            ],
            'card_cvc'    => [
                'rules'  => 'required|numeric|min_length[3]|max_length[4]',
                'errors' => ['numeric' => 'Le CVC est invalide.']
            ],
        ];

        if (! $this->validate($rules)) {
            return view('checkout', array_merge($cartData, [
                'validation' => $this->validator
            ]));
        }
        
        // Préparation des données pour le modèle
        $shippingDetails = [
            'address' => $this->request->getPost('address'),
            'city'    => $this->request->getPost('city'),
            'zip'     => $this->request->getPost('zip'),
        ];
        
        $orderId = $this->checkoutModel->processOrder($this->userId, $shippingDetails);
        
        if (!$orderId) {
             return redirect()->back()->withInput()->with('error', 'Une erreur technique est survenue lors de la création de la commande.');
        }

        return view('order_success');
    }
}
