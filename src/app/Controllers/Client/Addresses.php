<?php

namespace App\Controllers\Client;

use App\Controllers\Client\ClientBaseController;

class Addresses extends ClientBaseController
{
    public function index()
    {
        return redirect()->to('client/profile');
    }

    public function new()
    {
        $data = $this->clientData;
        $data['title'] = 'Nouvelle adresse';
        $data['address'] = null;
        
        return view('client/addresses/form', $data);
    }

    public function create()
    {
        $userId = $this->getUserId();

        $rules = [
            'street'        => 'required|min_length[3]|max_length[255]',
            'postal_code'   => 'required|min_length[4]|max_length[10]',
            'city'          => 'required|min_length[2]|max_length[100]',
            'country'       => 'required|min_length[2]|max_length[100]',
            'number'        => 'permit_empty|max_length[10]',
            'contact_phone' => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'user_id'       => $userId,
            'number'        => $this->request->getPost('number'),
            'street'        => $this->request->getPost('street'),
            'postal_code'   => $this->request->getPost('postal_code'),
            'city'          => $this->request->getPost('city'),
            'country'       => $this->request->getPost('country'),
            'contact_phone' => $this->request->getPost('contact_phone'),
        ];

        $this->addressModel->save($data);

        return redirect()->to('client/profile')->with('message', 'Adresse ajoutée avec succès.');
    }

    public function edit($id = null)
    {
        $userId = $this->getUserId();
        
        $address = $this->addressModel->where('user_id', $userId)->find($id);

        if (!$address) {
            return redirect()->to('client/profile')->with('error', 'Adresse introuvable.');
        }

        $data = $this->clientData;
        $data['title'] = 'Modifier l\'adresse';
        $data['address'] = $address;

        return view('client/addresses/form', $data);
    }

    public function update($id = null)
    {
        $userId = $this->getUserId();
        
        $address = $this->addressModel->where('user_id', $userId)->find($id);
        if (!$address) {
            return redirect()->to('client/profile')->with('error', 'Adresse introuvable.');
        }

        $rules = [
            'street'        => 'required|min_length[3]|max_length[255]',
            'postal_code'   => 'required|min_length[4]|max_length[10]',
            'city'          => 'required|min_length[2]|max_length[100]',
            'country'       => 'required|min_length[2]|max_length[100]',
            'number'        => 'permit_empty|max_length[10]',
            'contact_phone' => 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id'            => $id,
            'user_id'       => $userId,
            'number'        => $this->request->getPost('number'),
            'street'        => $this->request->getPost('street'),
            'postal_code'   => $this->request->getPost('postal_code'),
            'city'          => $this->request->getPost('city'),
            'country'       => $this->request->getPost('country'),
            'contact_phone' => $this->request->getPost('contact_phone'),
        ];

        $this->addressModel->save($data);

        return redirect()->to('client/profile')->with('message', 'Adresse mise à jour.');
    }

    public function delete($id = null)
    {
        $userId = $this->getUserId();
        
        $address = $this->addressModel->where('user_id', $userId)->find($id);

        if ($address) {
            $this->addressModel->delete($id);
            return redirect()->to('client/profile')->with('message', 'Adresse supprimée.');
        }

        return redirect()->to('client/profile')->with('error', 'Impossible de supprimer cette adresse.');
    }
}
