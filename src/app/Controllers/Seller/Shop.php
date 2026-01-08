<?php

namespace App\Controllers\Seller;

class Shop extends SellerBaseController
{
    public function index()
    {
        $userId = $this->getSellerId();
        // Affiche la boutique / profil vendeur
        $shop = $this->sellerModel->getFullProfile($userId);
        
        return view('seller/shop/index', [
            'shop' => $shop
        ]);
    }

    public function edit()
    {
        $userId = $this->getSellerId();
        // Formulaire d'édition
        $shop = $this->sellerModel->getFullProfile($userId);
        
        return view('seller/shop/edit', [
            'shop' => $shop
        ]);
    }

    public function update()
    {
        $userId = $this->getSellerId();
        $data = $this->request->getPost();

        // Traitement de la mise à jour
        if ($this->sellerModel->update($userId, $data)) {
            return redirect()->to('seller/shop')->with('message', 'Informations mises à jour.');
        }
        
        return redirect()->back()
                         ->withInput()
                         ->with('error', implode('<br>', $this->sellerModel->errors()));
    }
}
