<?php

namespace App\Controllers\Client;

use App\Models\ProductModel; 
use Exception;

class Reviews extends ClientBaseController
{
    // Liste des avis
    public function index()
    {
        $userId = $this->getUserId();

        $reviews = $this->reviewModel->getPaginatedReviewsForUser($userId, 8);

        $data = array_merge($this->clientData, [
            'reviews' => $reviews,
            'pager'   => $this->reviewModel->pager
        ]);

        return view('client/reviews/index', $data);
    }

    // Formulaire
    public function create($productId = null)
    {
        if (empty($productId)) {
            return redirect()->back()->with('error', 'Produit non spécifié.');
        }

        if (!$this->orderItemModel->hasUserPurchasedProduct($this->getUserId(), $productId)) {
            return redirect()->to('client/orders')->with('error', 'Vous devez avoir acheté et reçu ce produit pour laisser un avis.');
        }

        
        $product = $this->productModel->find($productId);

        if (!$product) {
            return redirect()->to('client/orders')->with('error', 'Produit introuvable.');
        }

        $existingReview = $this->reviewModel->getReviewForProductByUser($this->getUserId(), $productId);

        $data = $this->clientData; 
        $data['product'] = $product;
        $data['existingReview'] = $existingReview; 
        $data['title'] = $existingReview ? 'Modifier mon avis' : 'Laisser un avis';

        return view('client/reviews/create', $data);
    }

    // Traitement
    public function store()
    {
        $rules = [
            'product_id' => 'required|integer',
            'rating'     => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'comment'    => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $productId = $this->request->getPost('product_id');

        // CORRECTION ICI AUSSI
        if (!$this->orderItemModel->hasUserPurchasedProduct($this->getUserId(), $productId)) {
            return redirect()->back()->with('error', 'Action non autorisée. Vous n\'avez pas commandé ce produit.');
        }

        $existingReview = $this->reviewModel
            ->where('customer_id', $this->getUserId())
            ->where('product_id', $productId)
            ->first();

        $input = [
            'product_id'  => $productId,
            'rating'      => $this->request->getPost('rating'),
            'comment'     => $this->request->getPost('comment'),
            'customer_id' => $this->getUserId(),
            'moderation_status' => 'PUBLISHED',
            'published_at' => date('Y-m-d H:i:s')
        ];

        $message = 'Votre avis a été publié avec succès.';

        if ($existingReview) {
             $input['id'] = $existingReview->id;
             $message = 'Votre avis a été mis à jour avec succès.';
        }

        try {
            if ($this->reviewModel->save($input)) {
                 return redirect()->to('client/reviews')->with('message', $message);
            } else {
                $errors = $this->reviewModel->errors();
                return redirect()->back()->withInput()->with('error', 'Erreur sauvegarde: ' . implode(', ', $errors));
            }
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Erreur système: ' . $e->getMessage());
        }
    }}