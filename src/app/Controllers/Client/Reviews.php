<?php

namespace App\Controllers\Client;

use App\Models\ProductModel; // Import spécifique pour ce contrôleur

class Reviews extends ClientBaseController
{
    public function index()
    {
        $userId = $this->getUserId();

        // reviewModel est chargé magiquement
        $reviews = $this->reviewModel->getPaginatedReviewsForUser($userId, 8);

        $data = array_merge($this->clientData, [
            'reviews' => $reviews,
            'pager'   => $this->reviewModel->pager
        ]);

        return view('client/reviews/index', $data);
    }

    public function create($productId = null)
    {
        if (empty($productId)) {
            return redirect()->back()->with('error', 'Produit non spécifié.');
        }

        if (!$this->hasPurchasedProduct($productId)) {
            return redirect()->to('client/orders')->with('error', 'Vous devez avoir acheté et reçu ce produit pour laisser un avis.');
        }

        // On instancie ProductModel ici car il n'est pas dans le BaseController (et c'est très bien comme ça)
        $productModel = new ProductModel();
        $product = $productModel->find($productId);

        if (!$product) {
            return redirect()->to('client/orders')->with('error', 'Produit introuvable.');
        }

        $existingReview = $this->reviewModel
            ->where('customer_id', $this->getUserId())
            ->where('product_id', $productId)
            ->first();

        $data = $this->clientData; 
        $data['product'] = $product;
        $data['existingReview'] = $existingReview; 
        $data['title'] = $existingReview ? 'Modifier mon avis' : 'Laisser un avis';

        return view('client/reviews/create', $data);
    }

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

        if (!$this->hasPurchasedProduct($productId)) {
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
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Erreur système: ' . $e->getMessage());
        }
    }

    private function hasPurchasedProduct($productId): bool
    {
        $allowedStatuses = ['PAID', 'PREPARING', 'SHIPPED', 'DELIVERED'];
        
        // orderItemModel est chargé magiquement
        $purchase = $this->orderItemModel
            ->select('order_items.id')
            ->join('orders', 'orders.id = order_items.order_id')
            ->where('orders.customer_id', $this->getUserId())
            ->where('order_items.product_id', $productId)
            ->whereIn('orders.status', $allowedStatuses)
            ->first();

        return !empty($purchase);
    }
}