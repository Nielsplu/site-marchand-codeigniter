<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InitialiseMarketplace extends Migration
{
    public function up()
    {
        $this->db->disableForeignKeyChecks();

        // UTILISATEUR
        $this->forge->addField([
            'id_utilisateur'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'email'             => ['type' => 'VARCHAR', 'constraint' => 255, 'unique' => true],
            'mot_de_passe'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'nom'               => ['type' => 'VARCHAR', 'constraint' => 100],
            'prenom'            => ['type' => 'VARCHAR', 'constraint' => 100],
            'date_inscription'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_utilisateur', true);
        $this->forge->createTable('utilisateur', true);

        // CLIENT
        $this->forge->addField([
            'id_client'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_utilisateur'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'telephone'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'date_naissance'    => ['type' => 'DATE', 'null' => true],
        ]);
        $this->forge->addKey('id_client', true);
        $this->forge->addForeignKey('id_utilisateur', 'utilisateur', 'id_utilisateur', 'CASCADE', 'CASCADE');
        $this->forge->createTable('client', true);

        // VENDEUR
        $this->forge->addField([
            'id_vendeur'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_utilisateur'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nom_boutique'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'description_boutique'=> ['type' => 'TEXT', 'null' => true],
            'siret'               => ['type' => 'CHAR', 'constraint' => 14],
            'statut'              => ['type' => 'ENUM', 'constraint' => ['EN_ATTENTE_VALIDATION', 'VALIDE', 'REFUSE', 'SUSPENDU'], 'default' => 'EN_ATTENTE_VALIDATION'],
            'motif_refus'         => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id_vendeur', true);
        $this->forge->addForeignKey('id_utilisateur', 'utilisateur', 'id_utilisateur', 'CASCADE', 'CASCADE');
        $this->forge->createTable('vendeur', true);

        // ADMINISTRATEUR
        $this->forge->addField([
            'id_admin'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_utilisateur' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id_admin', true);
        $this->forge->addForeignKey('id_utilisateur', 'utilisateur', 'id_utilisateur', 'CASCADE', 'CASCADE');
        $this->forge->createTable('administrateur', true);

        // ADRESSE
        $this->forge->addField([
            'id_adresse' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_client'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'numero'     => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'rue'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'code_postal'=> ['type' => 'VARCHAR', 'constraint' => 10],
            'ville'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'pays'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'telephone_contact' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
        ]);
        $this->forge->addKey('id_adresse', true);
        $this->forge->addForeignKey('id_client', 'client', 'id_client', 'CASCADE', 'CASCADE');
        $this->forge->createTable('adresse', true);

        // CATEGORIE
        $this->forge->addField([
            'id_categorie' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nom'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'image_url'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id_categorie', true);
        $this->forge->createTable('categorie', true);

        // PRODUIT
        $this->forge->addField([
            'id_produit'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_vendeur'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'id_categorie'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'titre'             => ['type' => 'VARCHAR', 'constraint' => 150],
            'description_courte'=> ['type' => 'VARCHAR', 'constraint' => 255],
            'description_longue'=> ['type' => 'TEXT'],
            'prix'         => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'stock_disponible'  => ['type' => 'INT', 'constraint' => 11],
            'dimensions'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'matiere'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'statut_produit'    => ['type' => 'ENUM', 'constraint' => ['EN_ATTENTE_VALIDATION', 'APPROUVE', 'REFUSE', 'HORS_LIGNE', 'NON_DISPONIBLE'], 'default' => 'EN_ATTENTE_VALIDATION'],
            'date_creation'     => ['type' => 'DATETIME'],
            'motif_refus'       => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id_produit', true);
        $this->forge->addForeignKey('id_vendeur', 'vendeur', 'id_vendeur', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_categorie', 'categorie', 'id_categorie', 'RESTRICT', 'CASCADE');
        $this->forge->addKey('titre');      
        $this->forge->addKey('prix');   
        $this->forge->createTable('produit', true);

        // PHOTO_PRODUIT
        $this->forge->addField([
            'id_photo'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_produit'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'url'            => ['type' => 'VARCHAR', 'constraint' => 255],
            'ordre_affichage'=> ['type' => 'INT', 'default' => 0],
        ]);
        $this->forge->addKey('id_photo', true);
        $this->forge->addForeignKey('id_produit', 'produit', 'id_produit', 'CASCADE', 'CASCADE');
        $this->forge->createTable('photo_produit', true);

        // PANIE
        $this->forge->addField([
            'id_panier'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_client'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'unique' => true],
            'date_creation' => ['type' => 'DATETIME'],
            'total'         => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
        ]);
        $this->forge->addKey('id_panier', true);
        $this->forge->addForeignKey('id_client', 'client', 'id_client', 'CASCADE', 'CASCADE');
        $this->forge->createTable('panier', true);

        // LIGNE_PANIER
        $this->forge->addField([
            'id_panier'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'id_produit' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'quantite'   => ['type' => 'INT', 'constraint' => 11],
        ]);
        $this->forge->addKey(['id_panier', 'id_produit'], true);
        $this->forge->addForeignKey('id_panier', 'panier', 'id_panier', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_produit', 'produit', 'id_produit', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ligne_panier', true);

        // COMMANDE
        $this->forge->addField([
            'id_commande'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_client'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'id_adresse_liv' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'reference'      => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'date_commande'  => ['type' => 'DATETIME'],
            'statut'         => ['type' => 'ENUM', 'constraint' => ['EN_COURS_VALIDATION', 'PAYEE', 'EN_PREPARATION', 'EXPEDIEE', 'LIVREE', 'ANNULEE'], 'default' => 'EN_COURS_VALIDATION'],
            'mode_livraison' => ['type' => 'VARCHAR', 'constraint' => 100],
            'total_ttc'      => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'frais_port'     => ['type' => 'DECIMAL', 'constraint' => '10,2'],
        ]);
        $this->forge->addKey('id_commande', true);
        $this->forge->addForeignKey('id_client', 'client', 'id_client', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('id_adresse_liv', 'adresse', 'id_adresse', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('commande', true);

        // LIGNE_COMMANDE
        $this->forge->addField([
            'id_commande'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'id_produit'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'quantite'      => ['type' => 'INT', 'constraint' => 11],
            'prix_unitaire' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
        ]);
        $this->forge->addKey(['id_commande', 'id_produit'], true);
        $this->forge->addForeignKey('id_commande', 'commande', 'id_commande', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_produit', 'produit', 'id_produit', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('ligne_commande', true);

        // AVIS
        $this->forge->addField([
            'id_avis'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_client'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'id_produit'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'note'              => ['type' => 'TINYINT', 'constraint' => 1,'unsigned'   => true],
            'commentaire'       => ['type' => 'TEXT', 'null' => true],
            'date_publication'  => ['type' => 'DATETIME'],
            'statut_moderation' => ['type' => 'ENUM', 'constraint' => ['EN_ATTENTE', 'PUBLIE', 'REFUSE'],'default' => 'EN_ATTENTE'],
        ]);
        $this->forge->addKey('id_avis', true);
        $this->forge->addForeignKey('id_client', 'client', 'id_client', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_produit', 'produit', 'id_produit', 'CASCADE', 'CASCADE');
        $this->forge->createTable('avis', true);

        $this->db->enableForeignKeyChecks();
    }

    public function down()
    {
        $this->db->disableForeignKeyChecks();

        $this->forge->dropTable('avis', true);
        $this->forge->dropTable('ligne_commande', true);
        $this->forge->dropTable('commande', true);
        $this->forge->dropTable('ligne_panier', true);
        $this->forge->dropTable('panier', true);
        $this->forge->dropTable('photo_produit', true);
        $this->forge->dropTable('produit', true);
        $this->forge->dropTable('categorie', true);
        $this->forge->dropTable('adresse', true);
        $this->forge->dropTable('administrateur', true);
        $this->forge->dropTable('vendeur', true);
        $this->forge->dropTable('client', true);
        $this->forge->dropTable('utilisateur', true);

        $this->db->enableForeignKeyChecks();
    }
}