<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\LignePanier;

class LignePanierModel extends Model
{
    protected $table            = 'ligne_panier';
    protected $primaryKey       = 'id_ligne'; 
    protected $useAutoIncrement = true;       
    protected $returnType       = LignePanier::class;

    protected $allowedFields    = ['id_ligne', 'id_panier', 'id_produit', 'quantite'];

    protected $validationRules  = [
        'quantite' => 'required|integer|greater_than[0]',
    ];

    // Ajoute un article au panier ou met à jour la quantité si déjà présent dans l pa,nier
    public function ajouterArticle($idPanier, $idProduit, $quantite)
    {
        $ligne = $this->where('id_panier', $idPanier)
                      ->where('id_produit', $idProduit)
                      ->first();

        if ($ligne) {
            $ligne->quantite += $quantite;
            return $this->save($ligne); 
        } else {
            return $this->insert([
                'id_panier' => $idPanier,
                'id_produit' => $idProduit,
                'quantite' => $quantite
            ]);
        }
    }
}