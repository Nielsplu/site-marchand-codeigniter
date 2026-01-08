<?php

namespace App\Controllers\Client;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;

class Addresses extends BaseController
{
    use ResponseTrait;

    protected $addressModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->addressModel = new \App\Models\AddressModel();
    }

    public function index()
    {
        return view('client/addresses/index', [
            'addresses' => $this->addressModel->where('user_id', user_id())->findAll() // Assuming user_id helper
        ]);
    }

    public function show($id = null)
    {
        // ...
    }

    public function new()
    {
        return view('client/addresses/form', ['action' => 'create']);
    }

    public function create()
    {
        // ...
    }

    public function edit($id = null)
    {
        return view('client/addresses/form', ['action' => 'edit', 'address' => $this->addressModel->find($id)]);
    }

    public function update($id = null)
    {
        // ...
    }

    public function delete($id = null)
    {
        // ...
    }
}
