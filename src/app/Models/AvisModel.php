<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Avis;

class AvisModel extends Model
{
    protected $table            = 'avis';
    protected $primaryKey       = 'id_avis';
    protected $returnType       = Avis::class;

    protected $allowedFields    = [
        'id_produit',
        'id_client',
        'note',
        'commentaire',
        'date_publication',
        'statut_moderation' 
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'date_publication';
    protected $updatedField  = '';

    protected $validationRules = [
        'id_produit'        => 'required|integer',
        'id_client'         => 'required|integer',
        'note'              => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
        'commentaire'       => 'required|min_length[5]|max_length[1000]',
        'statut_moderation' => 'in_list[PUBLIE,REFUSE]', 
    ];
    
    protected $validationMessages = [
        'note' => [
            'less_than_equal_to' => 'La note doit être comprise entre 1 et 5.',
        ]
    ];

    //recupere les avis pour les afficher 
    public function getAvisPourProduit(int $idProduit)
    {
        return $this->select('avis.*, utilisateur.prenom, utilisateur.nom')
                    ->join('client', 'client.id_utilisateur = avis.id_client')
                    ->join('utilisateur', 'utilisateur.id_utilisateur = client.id_utilisateur')
                    ->where('avis.id_produit', $idProduit)
                    ->where('avis.statut_moderation', 'PUBLIE') 
                    ->orderBy('avis.date_publication', 'DESC')
                    ->findAll();
    }

    public function getStatsProduit(int $idProduit)
    {
        return $this->select('AVG(note) as note_moyenne, COUNT(id_avis) as nombre') 
                    ->where('id_produit', $idProduit)
                    ->where('statut_moderation', 'PUBLIE')
                    ->first();
    }

    //renvoie si un client a deja note un produit
    public function aDejaNote(int $idProduit, int $idClient): bool
    {
        return $this->where('id_produit', $idProduit)
                    ->where('id_client', $idClient)
                    ->countAllResults() > 0;
    }

    //Permet de moderer un avis
    public function moderateReview(int $idAvis, string $statut)
    {
        return $this->update($idAvis, ['statut_moderation' => $statut]);
    }

    //verifie si un client a achete et recu un produit avant de pouvoir le noter
    public function aAcheteEtRecu(int $idClient, int $idProduit): bool
    {
        return $this->db->table('commande')
            ->join('ligne_commande', 'commande.id_commande = ligne_commande.id_commande')
            ->where('commande.id_client', $idClient)
            ->where('ligne_commande.id_produit', $idProduit)
            ->where('commande.statut', 'LIVREE') 
            ->countAllResults() > 0;
    }

    public function countCriticalReviews() {
        return $this->where('note <=', 2)->countAllResults();
    }

    // Construction de la requête de base pour les avis
    private function _getReviewBuilder()
    {
        return $this->select('avis.*, produit.titre as product_name, produit.id_produit, utilisateur.nom, utilisateur.prenom, utilisateur.email')
                    ->join('produit', 'produit.id_produit = avis.id_produit')
                    ->join('client', 'client.id_utilisateur = avis.id_client')
                    ->join('utilisateur', 'utilisateur.id_utilisateur = client.id_utilisateur');
    }

    // Renvoie tous les avis avec pagination
    public function getAllReviews(int $perPage = 10)
    {
        return $this->_getReviewBuilder()->paginate($perPage, 'reviews');
    }

    // Renvoie les avis critiques (note <= 2) avec pagination
    public function getCriticalReviews(int $perPage = 10)
    {
        return $this->_getReviewBuilder()
                    ->where('avis.note <=', 2)
                    ->orderBy('avis.note', 'ASC')
                    ->orderBy('avis.date_publication', 'DESC')
                    ->paginate($perPage, 'reviews');
    }

    // Renvoie les avis refusés avec pagination
    public function getRejectedReviews(int $perPage = 10)
    {
        return $this->_getReviewBuilder()
                    ->where('avis.statut_moderation', 'REFUSE')
                    ->paginate($perPage, 'reviews');
    }

    // Renvoie les avis publiés avec pagination
    public function getPublishedReviews(int $perPage = 10)
    {
        return $this->_getReviewBuilder()
                    ->where('avis.statut_moderation', 'PUBLIE')
                    ->paginate($perPage, 'reviews');
    }

    public function getReviewsByFilter(?string $filter, int $perPage = 10)
    {
        return match ($filter) {
            'critique' => $this->getCriticalReviews($perPage),
            'refuse'   => $this->getRejectedReviews($perPage),
            'publie'   => $this->getPublishedReviews($perPage),
            default    => $this->getAllReviews($perPage),
        };
    }
}