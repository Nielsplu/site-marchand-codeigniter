<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class JeuDeDonnees extends Seeder
{
    public function run()
    {
        // On nettoie les tables pour éviter les doublons à chaque lancement
        // Attention à l'ordre à cause des clés étrangères
        $this->db->disableForeignKeyChecks();
        $this->db->table('avis')->truncate();
        $this->db->table('ligne_commande')->truncate();
        $this->db->table('commande')->truncate();
        $this->db->table('ligne_panier')->truncate();
        $this->db->table('panier')->truncate();
        $this->db->table('photo_produit')->truncate();
        $this->db->table('produit')->truncate();
        $this->db->table('categorie')->truncate();
        $this->db->table('vendeur')->truncate();
        $this->db->table('client')->truncate();
        $this->db->table('administrateur')->truncate();
        $this->db->table('utilisateur')->truncate();
        $this->db->enableForeignKeyChecks();

        // =================================================================
        // 1. LES UTILISATEURS (Admin, Vendeurs, Clients)
        // =================================================================
        
        // A. L'ADMINISTRATEUR
        $idAdmin = $this->creerUtilisateur('admin@tapis.com', 'Boss', 'Admin');
        $this->db->table('administrateur')->insert(['id_utilisateur' => $idAdmin]);

        // B. VENDEUR 1 : "Tapis d'Orient" (Celui qui vend bien)
        $idVendeur1 = $this->creerUtilisateur('vendeur@tapis.com', 'Marchand', 'Pierre');
        $this->db->table('vendeur')->insert([
            'id_utilisateur' => $idVendeur1,
            'nom_boutique'   => 'Tapis d\'Orient',
            'siret'          => '12345678901234',
            'statut'         => 'VALIDE',
            'description_boutique' => 'La référence du tapis persan depuis 1990.',
            'date_creation'  => date('Y-m-d H:i:s')
        ]);

        // C. VENDEUR 2 : "Boutique Louche" (En attente de validation pour Dashboard Admin)
        $idVendeur2 = $this->creerUtilisateur('nouveau@vendeur.com', 'Dubois', 'Jean');
        $this->db->table('vendeur')->insert([
            'id_utilisateur' => $idVendeur2,
            'nom_boutique'   => 'Boutique Louche',
            'siret'          => '98765432109876',
            'statut'         => 'EN_ATTENTE_VALIDATION', // <--- Pour tester l'admin
            'date_creation'  => date('Y-m-d H:i:s')
        ]);

        // D. CLIENT : "Alice" (Qui achète)
        $idClient = $this->creerUtilisateur('alice@mail.com', 'Wonder', 'Alice');
        $this->db->table('client')->insert([
            'id_utilisateur' => $idClient,
            'telephone'      => '0612345678'
        ]);

        // =================================================================
        // 2. LES CATÉGORIES
        // =================================================================
        $cats = [
            ['nom' => 'Salon Moderne', 'alias' => 'salon-moderne'],
            ['nom' => 'Chambre Enfant', 'alias' => 'chambre-enfant'],
            ['nom' => 'Tapis d\'Extérieur', 'alias' => 'exterieur'],
        ];
        
        $catIds = [];
        foreach ($cats as $cat) {
            $this->db->table('categorie')->insert($cat);
            $catIds[] = $this->db->insertID();
        }

        // =================================================================
        // 3. LES PRODUITS (Mixte pour tester tous les cas)
        // =================================================================
        
        $produitsIds = [];

        // --- Produit 1 : Le Best-Seller (Stock OK, Avis OK) ---
        $produitsIds[] = $this->creerProduit($idVendeur1, $catIds[0], "Tapis Persan Royal", 450.00, 50, 'APPROUVE');
        
        // --- Produit 2 : Stock BAS (Pour tester l'alerte rouge) ---
        $produitsIds[] = $this->creerProduit($idVendeur1, $catIds[0], "Tapis Rouge Vintage", 120.00, 2, 'APPROUVE');

        // --- Produit 3 : En Rupture (Stock 0) ---
        $produitsIds[] = $this->creerProduit($idVendeur1, $catIds[1], "Tapis Ours Polaire", 80.00, 0, 'APPROUVE');

        // --- Produit 4 : En Attente (Pour Dashboard Admin) ---
        $this->creerProduit($idVendeur1, $catIds[2], "Tapis Volant (Prototype)", 9999.00, 1, 'EN_ATTENTE_VALIDATION');

        // --- Boucle pour remplir un peu le catalogue ---
        for ($i = 5; $i <= 10; $i++) {
            $produitsIds[] = $this->creerProduit($idVendeur1, $catIds[rand(0, 2)], "Tapis Standard n°$i", rand(50, 200), rand(5, 20), 'APPROUVE');
        }

        // =================================================================
        // 4. LES COMMANDES (Historique pour Dashboard Vendeur & CA Admin)
        // =================================================================
        
        // Commande 1 : Payée le mois dernier (CA : 450€)
        $this->creerCommande($idClient, $produitsIds[0], 1, 450.00, '-1 month', 'PAYEE');

        // Commande 2 : Payée hier (CA : 240€ = 2 x 120)
        $this->creerCommande($idClient, $produitsIds[1], 2, 120.00, '-1 day', 'PAYEE');

        // Commande 3 : Annulée (Ne doit pas compter dans le CA)
        $this->creerCommande($idClient, $produitsIds[0], 1, 450.00, '-2 days', 'ANNULEE');
        
        // Commande 4 : Nouvelle commande aujourd'hui
        $this->creerCommande($idClient, $produitsIds[5], 1, 150.00, 'now', 'PAYEE');

        // =================================================================
        // 5. LES AVIS (Pour tester les étoiles)
        // =================================================================
        $this->db->table('avis')->insert([
            'id_client' => $idClient,
            'id_produit' => $produitsIds[0], // Sur le Tapis Royal
            'note' => 5,
            'commentaire' => 'Incroyable qualité, je recommande !',
            'statut_moderation' => 'PUBLIE'
        ]);
        
        $this->db->table('avis')->insert([
            'id_client' => $idClient,
            'id_produit' => $produitsIds[0],
            'note' => 4,
            'commentaire' => 'Très bien mais un peu cher.',
            'statut_moderation' => 'PUBLIE'
        ]);
    }

    // --- FONCTIONS UTILITAIRES POUR ALLEGER LE CODE ---

    private function creerUtilisateur($email, $nom, $prenom) {
        $data = [
            'email' => $email,
            'mot_de_passe' => password_hash('123456', PASSWORD_DEFAULT),
            'nom' => $nom,
            'prenom' => $prenom,
            'date_inscription' => date('Y-m-d H:i:s')
        ];
        $this->db->table('utilisateur')->insert($data);
        return $this->db->insertID();
    }

    private function creerProduit($idVendeur, $idCat, $titre, $prix, $stock, $statut) {
        $this->db->table('produit')->insert([
            'id_vendeur' => $idVendeur,
            'id_categorie' => $idCat,
            'titre' => $titre,
            'alias' => url_title($titre, '-', true),
            'description_courte' => "Description courte de $titre",
            'description_longue' => "Voici une description longue pour $titre. Lorem ipsum dolor sit amet.",
            'prix' => $prix,
            'stock_disponible' => $stock,
            'dimensions' => '200x300',
            'statut_produit' => $statut,
            'date_creation' => date('Y-m-d H:i:s')
        ]);
        $id = $this->db->insertID();

        // Ajout d'une photo par défaut
        $this->db->table('photo_produit')->insert([
            'id_produit' => $id,
            'nom_fichier' => 'tapis_sample.jpg', // Assure-toi d'avoir une image si possible, sinon le onerror du CSS prendra le relais
            'ordre_affichage' => 1
        ]);

        return $id;
    }

    private function creerCommande($idClient, $idProduit, $qte, $prixUnitaire, $dateStr, $statut) {
        // Date relative (ex: "-1 month")
        $date = Time::parse($dateStr)->toDateTimeString();
        $total = $qte * $prixUnitaire;

        $this->db->table('commande')->insert([
            'id_client' => $idClient,
            'reference' => 'CMD-' . strtoupper(uniqid()),
            'date_commande' => $date,
            'statut' => $statut,
            'total_ttc' => $total, 
            'frais_port' => 0,
            'mode_livraison' => 'Standard',
            'adresse_liv_rue' => '1 rue de la Paix',
            'adresse_liv_cp' => '75000',
            'adresse_liv_ville' => 'Paris',
            'adresse_liv_pays' => 'France'
        ]);
        $idCmd = $this->db->insertID();

        $this->db->table('ligne_commande')->insert([
            'id_commande' => $idCmd,
            'id_produit' => $idProduit,
            'quantite' => $qte,
            'prix_unitaire' => $prixUnitaire
        ]);
    }
}