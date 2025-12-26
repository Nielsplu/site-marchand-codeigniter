<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\PhotoProduit;

class PhotoProduitModel extends Model
{
    protected $table            = 'photo_produit';
    protected $primaryKey       = 'id_photo';
    protected $returnType       = PhotoProduit::class;

    protected $allowedFields    = ['id_produit', 'nom_fichier'];

    // Récupère toutes les images d'un produit dans le bon ordre
    public function getGalerie(int $idProduit)
    {
        return $this->where('id_produit', $idProduit)
                    ->orderBy('ordre_affichage', 'ASC')
                    ->findAll();
    }
}