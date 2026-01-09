<?php

namespace App\Controllers\Client;

use App\Controllers\Client\ClientBaseController;
use App\Models\ProductModel;

class Reviews extends ClientBaseController
{
    /**
     * Display a list of user's reviews.
     */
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

    /**
     * Display the review creation form for a specific product.
     *
     * @param int|string|null $productId
     */
    public function create($productId = null)
    {
        // Ensure we have a product ID
        if (empty($productId)) {
            return redirect()->back()->with('error', 'Produit non spécifié.');
        }

        // Load the product details
        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if (!$product) {
            return redirect()->to('client/orders')->with('error', 'Produit introuvable.');
        }

        // Prepare data for the view
        $data = $this->clientData; // Contains 'user'
        $data['product'] = $product;
        $data['title'] = 'Laisser un avis';

        return view('client/reviews/create', $data);
    }

    /**
     * Store the submitted review in the database.
     */
    public function store()
    {
        // Retrieve POST data
        $rules = [
            'product_id' => 'required|integer',
            'rating'     => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'comment'    => 'required|min_length[5]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $input = [
            'product_id'  => $this->request->getPost('product_id'),
            'rating'      => $this->request->getPost('rating'),
            'comment'     => $this->request->getPost('comment'),
            'customer_id' => $this->getUserId(),
            'moderation_status' => 'PUBLISHED'
        ];
        
        // $this->reviewModel is initialized in ClientBaseController
        if ($this->reviewModel->save($input)) {
             return redirect()->to('client/orders')->with('message', 'Votre avis a été publié et est en attente de modération.');
        }

        return redirect()->back()->withInput()->with('error', 'Une erreur est survenue lors de la sauvegarde de votre avis.');
    }
}
