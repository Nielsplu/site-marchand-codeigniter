<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\LigneCommande;

class LigneCommandeModel extends Model
{
    protected $table            = 'ligne_commande';
    protected $primaryKey       = 'id_ligne_commande';
    protected $returnType       = LigneCommande::class;

    protected $allowedFields    = [
        'id_ligne_commande',
        'id_commande', 
        'id_produit', 
        'quantite', 
        'prix_unitaire'
    ];

    //Verification
    protected $validationRules = [
        'quantite'      => 'required|integer|greater_than[0]',
        'prix_unitaire' => 'required|decimal|greater_than_equal_to[0]',
    ];

    // Récupère l'historique des ventes 
    // Apres a voir car la il y a une pagination et si c'est utilse 
    // on peut faire une autre methode sans pagination mais peut etre plus lourd en requete
    public function getVentesVendeur(int $idVendeur, int $perPage = 10)
    {
        return $this->select('ligne_commande.quantite, ligne_commande.prix_unitaire, commande.date_commande, commande.statut, produit.titre, utilisateur.nom as nom_client, utilisateur.prenom as prenom_client')
                    ->join('produit', 'produit.id_produit = ligne_commande.id_produit')
                    ->join('commande', 'commande.id_commande = ligne_commande.id_commande')
                    ->join('client', 'client.id_utilisateur = commande.id_client')
                    ->join('utilisateur', 'utilisateur.id_utilisateur = client.id_utilisateur')
                    ->where('produit.id_vendeur', $idVendeur)
                    ->where('commande.statut !=', 'ANNULEE')
                    ->orderBy('commande.date_commande', 'DESC')
                    ->paginate($perPage);
    }
}