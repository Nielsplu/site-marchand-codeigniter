<?php

namespace App\Controllers\Admin;

use App\Entities\Categorie;

class Categories extends AdminBaseController
{
    public function index()
    {
        $data = array_merge($this->adminData, [
            'titre'      => 'Gestion des Catégories',
            'categories' => $this->categorieModel->orderBy('nom', 'ASC')->paginate(10),
            'pager'      => $this->categorieModel->pager,
        ]);

        return view('admin/categories/index', $data);
    }

    public function create()
    {
        $data = array_merge($this->adminData, [
            'titre'    => 'Nouvelle Catégorie',
            'category' => new Categorie(),
            'action'   => 'create'
        ]);
        return view('admin/categories/form', $data);
    }

    public function edit($id)
    {
        $category = $this->categorieModel->find($id);

        if (!$category) {
            return redirect()->to('admin/categories')->with('error', 'Catégorie introuvable.');
        }

        $data = array_merge($this->adminData, [
            'titre'    => 'Modifier la catégorie : ' . $category->nom,
            'category' => $category,
            'action'   => 'edit'
        ]);
        return view('admin/categories/form', $data);
    }

    public function update()
    {
        $id = $this->request->getPost('id_categorie');
        $data = [
            'nom'         => $this->request->getPost('nom'),
            'alias'       => $this->request->getPost('alias'),
            'description' => $this->request->getPost('description'),
        ];

        if (!empty($id)) {
            $data['id_categorie'] = $id;
        }

        if ($this->categorieModel->save($data)) {
            $message = empty($id) ? 'Catégorie créée avec succès.' : 'Catégorie mise à jour.';
            return redirect()->to('admin/categories')->with('success', $message);
        } else {
            return redirect()->back()->withInput()->with('errors', $this->categorieModel->errors());
        }
    }

    public function delete($id)
    {
        if ($this->categorieModel->find($id)) {
            try {
                $this->categorieModel->delete($id);
                return redirect()->back()->with('success', 'Catégorie supprimée.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Impossible de supprimer (elle contient peut-être des produits).');
            }
        }
        return redirect()->back()->with('error', 'Catégorie introuvable.');
    }
}