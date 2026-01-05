<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Commande;

class CommandeModel extends Model
{
    protected $table            = 'commande';
    protected $primaryKey       = 'id_commande';
    protected $returnType       = Commande::class;

    protected $allowedFields    = [
        'id_client', 'reference', 'date_commande', 'statut',
        'mode_livraison', 'adresse_liv_rue', 'adresse_liv_cp', 
        'adresse_liv_ville', 'adresse_liv_pays', 'total_ttc', 'frais_port'
    ];

    protected $beforeInsert = ['genererReference'];

    protected $validationRules = [
        'total_ttc' => 'required|decimal|greater_than[0]',
        'statut'    => 'in_list[EN_COURS_VALIDATION,PAYEE,EN_PREPARATION,EXPEDIEE,LIVREE,ANNULEE]',
        'reference' => 'is_unique[commande.reference]', 
    ];



    // Récupérer toutes les commandes avec infos client pour l'admin
    public function getAllOrdersWithClient(int $perPage = 15, ?string $statut = null)
    {
        $builder = $this->select('commande.*, utilisateur.nom, utilisateur.prenom, utilisateur.email') 
                        ->join('client', 'client.id_utilisateur = commande.id_client', 'left') 
                        ->join('utilisateur', 'utilisateur.id_utilisateur = client.id_utilisateur', 'left')
                        ->orderBy('date_commande', 'DESC');

        if ($statut && array_key_exists($statut, $this->getStatutCommandes())) {
            $builder->where('commande.statut', $statut);
        }

        return $builder->paginate($perPage, 'orders');
    }

    // Calcul du montant total global
    public function getGlobalTotalAmount(): float
    {
        $result = $this->selectSum('total_ttc')->get()->getRow();
        return (float) ($result->total_ttc ?? 0.0);
    }

    // Pour l'affichage propre des statuts dans les vues
    public function getStatutCommandes(): array
    {
        return [
            'EN_COURS_VALIDATION' => 'En cours de validation',
            'PAYEE'               => 'Payée',
            'EN_PREPARATION'      => 'En préparation',
            'EXPEDIEE'            => 'Expédiée',
            'LIVREE'              => 'Livrée',
            'ANNULEE'             => 'Annulée',
        ];
    }


    // Historique des commandes d'un client
    public function getHistoriqueClient(int $idClient)
    {
        return $this->where('id_client', $idClient)
                    ->orderBy('date_commande', 'DESC')
                    ->findAll();
    }

    // Retrouver une commande par référence
    public function getParReference(string $reference)
    {
        return $this->where('reference', $reference)->first();
    }

    // Détails complets pour une facture ou page détail
    public function getCommandeAvecIdentite(int $idCommande)
    {
        return $this->select('commande.*, utilisateur.nom, utilisateur.prenom, utilisateur.email, client.telephone')
                    ->join('client', 'client.id_utilisateur = commande.id_client')
                    ->join('utilisateur', 'utilisateur.id_utilisateur = client.id_utilisateur')
                    ->find($idCommande);
    }

    protected function genererReference(array $data)
    {
        if (!isset($data['data']['reference'])) {
            $ref = 'CMD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
            $data['data']['reference'] = $ref;
        }
        return $data;
    }

    // Pour les stats rapides 
    public function getCommandesEnCours()
    {
        $statutsEnCours = ['EN_COURS_VALIDATION', 'PAYEE', 'EN_PREPARATION', 'EXPEDIEE'];
        return $this->whereIn('statut', $statutsEnCours)
                    ->orderBy('date_commande', 'DESC')
                    ->findAll();
    }

    // Total des ventes validées
    public function getTotalSales(): float
    {
        $result = $this->selectSum('total_ttc')
                        ->whereIn('statut', ['PAYEE', 'EN_PREPARATION', 'EXPEDIEE', 'LIVREE'])
                        ->first();
        
        return $result->total_ttc ?? 0.0;
    }

    // Nombre de commandes validées
    public function countValidOrders(): int
    {
        return $this->whereIn('statut', ['PAYEE', 'EN_PREPARATION', 'EXPEDIEE', 'LIVREE'])
                    ->countAllResults();
    }

    // Dernières commandes (Dashboard)
    public function getRecentOrders(int $limit = 5)
    {
        return $this->select('commande.*, utilisateur.nom, utilisateur.prenom') 
                    ->join('client', 'client.id_utilisateur = commande.id_client')
                    ->join('utilisateur', 'utilisateur.id_utilisateur = client.id_utilisateur')
                    ->orderBy('date_commande', 'DESC')
                    ->findAll($limit);
    }
}