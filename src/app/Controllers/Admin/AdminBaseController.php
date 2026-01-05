<?php

namespace App\Controllers\Admin;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use App\Controllers\BaseController;
use App\Models\ProduitModel;
use App\Models\VendeurModel;
use App\Models\UtilisateurModel;
use App\Models\CommandeModel;
use App\Models\AvisModel;
use App\Models\CategorieModel;

class AdminBaseController extends BaseController
{
    protected $produitModel;
    protected $vendeurModel;
    protected $userModel;
    protected $commandeModel;
    protected $avisModel;
    protected $categorieModel;

    protected $adminData = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->produitModel   = new ProduitModel();
        $this->vendeurModel   = new VendeurModel();
        $this->userModel      = new UtilisateurModel();
        $this->commandeModel  = new CommandeModel();
        $this->avisModel      = new AvisModel();
        $this->categorieModel = new CategorieModel();

        $this->adminData = [
            'nbProduitsAttente' => $this->produitModel->countProduitsEnAttente(),
            'nbVendeursAttente' => $this->vendeurModel->countVendeursEnAttente(),
        ];
    }
}