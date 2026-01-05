<?php

namespace App\Controllers\Products;

use App\Controllers\BaseController;
use App\Models\ProduitModel;

class CatalogueController extends BaseController
{
    public function index()
    {
        $produitModel = new ProduitModel();

        $data['produits'] = $produitModel->getProduitsAvecImage(9);

        return view('catalogue', $data);
    }
}
