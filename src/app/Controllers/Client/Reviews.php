<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;

class Reviews extends BaseController
{
    public function create($productId)
    {
        return view('client/reviews/create', ['productId' => $productId]);
    }

    public function store()
    {
        // Store review logic
        return redirect()->to('client/orders')->with('success', 'Review submitted');
    }
}
