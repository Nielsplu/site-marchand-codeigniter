<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Produit;

class ProduitModel extends Model
{
    protected $table            = 'produit';
    protected $primaryKey       = 'id_produit';
    
    protected $returnType       = Produit::class;

    protected $allowedFields = [
        'id_vendeur',
        'id_categorie',
        'titre',
        'alias',
        'description_courte',
        'description_longue',
        'prix',
        'stock_disponible',
        'dimensions',
        'matiere',
        'statut_produit',
        'date_creation',
        'motif_refus'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'date_creation';
    protected $updatedField  = null;

    //Verification
    protected $validationRules = [
        'titre'            => 'required|min_length[3]|max_length[150]',
        'prix'             => 'required|decimal|greater_than[0]',
        'stock_disponible' => 'required|integer|greater_than_equal_to[0]',
        'id_categorie'     => 'required|integer',
    ];

    // Récupère les produits avec leur image principale
    public function getProduitsAvecImage($limit = 10)
    {
        return $this->select('produit.id_produit, produit.titre, produit.prix, produit.alias, produit.description_courte, photo_produit.nom_fichier as image')
                    ->join('photo_produit', 'photo_produit.id_produit = produit.id_produit AND photo_produit.ordre_affichage = 1', 'left')
                    ->where('produit.statut_produit', 'APPROUVE')
                    ->orderBy('produit.date_creation', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    // Récupère les produits en attente de validation pour l'admin
    public function getProduitsEnAttente()
    {
        return $this->select('produit.id_produit, produit.titre, produit.prix, produit.date_creation, vendeur.nom_boutique')
                    ->join('vendeur', 'vendeur.id_utilisateur = produit.id_vendeur')
                    ->where('produit.statut_produit', 'EN_ATTENTE_VALIDATION')
                    ->findAll();
    }

    // Recherche par mot-clé 
    public function rechercher(string $terme)
    {
        return $this->select('produit.*, photo_produit.nom_fichier as image')
                    ->join('photo_produit', 'photo_produit.id_produit = produit.id_produit AND photo_produit.ordre_affichage = 1', 'left')
                    ->groupStart() 
                        ->like('titre', $terme)
                        //Je sais pas si necessaire 
                        //->orLike('description_courte', $terme)
                    ->groupEnd()
                    ->where('statut_produit', 'APPROUVE')
                    ->findAll();
    }

    // Affichage par catégorie 
    public function getParCategorie(int $idCategorie)
    {
        return $this->select('produit.*, photo_produit.nom_fichier as image')
                    ->join('photo_produit', 'photo_produit.id_produit = produit.id_produit AND photo_produit.ordre_affichage = 1', 'left')
                    ->where('statut_produit', 'APPROUVE')
                    ->where('id_categorie', $idCategorie)
                    ->orderBy('prix', 'ASC')
                    ->findAll();
    }

    // Décrémente le stock d'un produit après une commande de la quantite donnée
    public function decrementerStock(int $idProduit, int $qte)
    {
        $this->db->table('produit')
                ->where('id_produit', $idProduit)
                ->decrement('stock_disponible', $qte);
    }

    // Récupère des produits similaires dans la même catégorie
    public function getSimilaires(int $idCategorie, int $idProduitExclu)
    {
        return $this->select('produit.id_produit, produit.titre, produit.prix, produit.alias, photo_produit.nom_fichier as image')
                    ->join('photo_produit', 'photo_produit.id_produit = produit.id_produit AND photo_produit.ordre_affichage = 1', 'left')
                    ->where('produit.id_categorie', $idCategorie)
                    ->where('produit.id_produit !=', $idProduitExclu)
                    ->where('produit.statut_produit', 'APPROUVE')
                    ->limit(4)
                    ->findAll();
    }
    
}