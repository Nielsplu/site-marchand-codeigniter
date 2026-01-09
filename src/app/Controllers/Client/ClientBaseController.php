<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\UserModel;
use App\Models\AddressModel;
use App\Models\ReviewModel;
use App\Models\CustomerModel;

class ClientBaseController extends BaseController
{
    protected $orderModel;
    protected $orderItemModel;
    protected $userModel;
    protected $addressModel;
    protected $reviewModel;
    protected $customerModel;
    protected $clientData = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->orderModel     = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        $this->userModel      = new UserModel();
        $this->addressModel   = new AddressModel();
        $this->reviewModel    = new ReviewModel();
        $this->customerModel  = new CustomerModel();

        // Common data for views
        // Ensure user is not null to avoid crashes in views
        $user = $this->getCurrentUser();
        if (!$user) {
            // Force logout if user not found (e.g. deleted account or session issue)
            if (!url_is('auth/login')) {
                 header('Location: ' . site_url('auth/logout'));
                 exit;
            }
        }
        $this->clientData['user'] = $user;
    }

    protected function getUserId(): int
    {
        // For development/testing if no session, defaulting to 1 or similar if needed, 
        // but typically session()->get('user_id')
        // Assuming AuthFilter handles access, so we just get ID.
        if (!session()->has('user_id')) {
            // BYPASS FOR TESTING: default to user 1 if not logged in
            return 10;
        }
        return (int)session()->get('user_id');
    }

    protected function getCurrentUser()
    {
        $userId = $this->getUserId();
        // Use CustomerModel to get full profile (User + Customer data)
        return $this->customerModel->getFullProfile($userId);
    }
}
