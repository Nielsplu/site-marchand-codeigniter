<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;

class Orders extends BaseController
{
    protected $orderModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->orderModel = new \App\Models\OrderModel();
    }

    public function index()
    {
        return view('client/orders/index', [
            'orders' => $this->orderModel->where('customer_id', user_id())->findAll()
        ]);
    }

    public function show($id = null)
    {
        return view('client/orders/show', [
            'order' => $this->orderModel->find($id)
        ]);
    }
}
