<?php

namespace App\Controllers\Products;

use App\Controllers\BaseController;
use App\Models\ProduitModel;

class ProduitController extends BaseController
{
    public function index()
    {
        $produitModel = new ProduitModel();

        $data['produits'] = $produitModel->getProduitsAvecImage(6);

        return view('ficheProduit', $data);
    }
}
