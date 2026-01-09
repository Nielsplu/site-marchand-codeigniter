<?php

namespace App\Controllers\Seller;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use App\Models\ProductPhotoModel;
use App\Models\ReviewModel;
use App\Models\SellerModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;


class SellerBaseController extends BaseController
{
    protected $productModel;
    protected $orderItemModel;
    protected $reviewModel;
    protected $photoModel;
    protected $categoryModel;
    protected $sellerModel;

    // Initialisation des modèles communs aux controleurs vendeur
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // on charge tout les models ici pour pas avoir a le faire a chaque fois
        $this->productModel   = new ProductModel();
        $this->orderItemModel = new OrderItemModel();
        $this->reviewModel    = new ReviewModel();
        $this->photoModel     = new ProductPhotoModel(); 
        $this->categoryModel  = new CategoryModel();
        $this->sellerModel    = new SellerModel();
    }

    //Fonction a changer lors de la gestion des connexion vendeur 
    protected function getSellerId(): int
    {
        if ($newId = $this->request->getGet('seller_id')) {
            session()->set('simulated_seller_id', (int)$newId);
        }
        
<<<<<<< HEAD
        return (int)(session()->get('simulated_seller_id') ?? 5);
=======
        return (int)(session()->get('simulated_seller_id') ?? 1);
>>>>>>> 14-creaton-vue-vendeur-gestion-de-l-uploads-des-images
    }
 
    //renvoi une erreur propre soit en json si c du ajax soit en redirigean
    protected function responseOrFail($message, $code = 400, $isValidation = false)
    {
        // Réponse AJAX
         if ($this->request->isAJAX()) {
             $data = $isValidation ? ['errors' => $message] : ['error' => $message];
             return $this->response->setJSON($data)->setStatusCode($code);
         }
         
         // transforme le tableau d'erreur en string pour l'affichage
         $msgString = is_array($message) ? implode(', ', $message) : $message;
         return redirect()->back()->with('error', $msgString);
    }
}
