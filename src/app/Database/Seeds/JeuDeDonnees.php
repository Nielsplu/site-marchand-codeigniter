<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JeuDeDonnees extends Seeder
{
    public function run()
    {
        helper('url');

        $this->db->disableForeignKeyChecks();
        $tables = ['avis', 'ligne_commande', 'commande', 'ligne_panier', 'panier', 'photo_produit', 'produit', 'categorie', 'adresse', 'vendeur', 'client', 'administrateur', 'utilisateur'];
        foreach ($tables as $table) {
            if ($this->db->tableExists($table)) {
                $this->db->table($table)->truncate();
            }
        }
        $this->db->enableForeignKeyChecks();

        $adminIds = [];
        $adminIds[] = $this->creerUtilisateur('admin@tapis.com', 'System', 'Admin', 'ADMIN');
        $adminIds[] = $this->creerUtilisateur('staff@tapis.com', 'Moderateur', 'Marc', 'ADMIN');
        foreach ($adminIds as $id) {
            $this->db->table('administrateur')->insert(['id_utilisateur' => $id]);
        }

        $vendeurIds = [];
        $boutiques = [
            ['nom' => 'Tapis d\'Orient', 'desc' => 'Spécialiste soie et laine.'],
            ['nom' => 'Artisanat Berbère', 'desc' => 'Import direct du Maroc.'],
            ['nom' => 'Modern Rugs Co', 'desc' => 'Designs contemporains.'],
            ['nom' => 'Luxe et Tradition', 'desc' => 'Tapis rares de collection.'],
            ['nom' => 'Eco-Tapis', 'desc' => 'Matières recyclées et naturelles.'],
        ];

        foreach ($boutiques as $idx => $b) {
            $vid = $this->creerUtilisateur("vendeur$idx@mail.com", "Nom$idx", "Prenom$idx", "VENDEUR");
            $vendeurIds[] = $vid;
            
            $statutVendeur = (rand(1, 10) > 3) ? 'VALIDE' : 'EN_ATTENTE_VALIDATION'; 

            $this->db->table('vendeur')->insert([
                'id_utilisateur' => $vid,
                'nom_boutique'   => $b['nom'],
                'siret'          => '123456789' . str_pad($idx, 5, '0', STR_PAD_LEFT),
                'statut'         => $statutVendeur, 
                'description_boutique' => $b['desc'],
                'date_creation'  => date('Y-m-d H:i:s', strtotime("-$idx months"))
            ]);
        }

        $clientIds = [];
        for ($i = 0; $i < 30; $i++) {
            $cid = $this->creerUtilisateur("client$i@mail.com", "ClientNom$i", "ClientPrenom$i", "CLIENT");
            $clientIds[] = $cid;
            $this->db->table('client')->insert([
                'id_utilisateur' => $cid,
                'telephone'      => '06' . str_pad($i, 8, '0', STR_PAD_LEFT)
            ]);
        }

        $categories = [
            ['nom' => 'Persan Traditionnel', 'alias' => 'persan-traditionnel'],
            ['nom' => 'Berbère & Kilim', 'alias' => 'berbere-kilim'],
            ['nom' => 'Design Scandinave', 'alias' => 'design-scandinave'],
            ['nom' => 'Chambre Enfant', 'alias' => 'chambre-enfant'],
            ['nom' => 'Vintage & Usé', 'alias' => 'vintage-use'],
            ['nom' => 'Extérieur & Jardin', 'alias' => 'exterieur-jardin'],
            ['nom' => 'Soie de Luxe', 'alias' => 'soie-de-luxe'],
            ['nom' => 'Shaggy & Moelleux', 'alias' => 'shaggy-moelleux'],
        ];

        $catIds = [];
        foreach ($categories as $cat) {
            $this->db->table('categorie')->insert($cat);
            $catIds[] = $this->db->insertID();
        }

        $produitIds = [];
        $rug_prefixes = ['Royal', 'Antique', 'Minimalist', 'Boho', 'Abstract', 'Classic', 'Imperial', 'Ethnic'];
        $rug_suffixes = ['Tapestry', 'Wool Rug', 'Hand-woven', 'Silk Piece', 'Carpet', 'Flatweave'];

        foreach ($vendeurIds as $vid) {
            for ($p = 0; $p < 8; $p++) {
                $name = $rug_prefixes[array_rand($rug_prefixes)] . ' ' . $rug_suffixes[array_rand($rug_suffixes)] . ' ' . uniqid();
                $price = rand(80, 2500);
                $stock = rand(0, 20);
                $cat = $catIds[array_rand($catIds)];
                $statut = (rand(0, 10) > 1) ? 'APPROUVE' : 'EN_ATTENTE_VALIDATION';
                
                $produitIds[] = $this->creerProduit($vid, $cat, $name, $price, $stock, $statut);
            }
        }

        foreach ($clientIds as $cid) {
            $nbCommandes = rand(1, 4);
            for ($c = 0; $c < $nbCommandes; $c++) {
                $pId = $produitIds[array_rand($produitIds)];
                $qty = rand(1, 2);
                $price = rand(150, 600);
                $days = rand(1, 365);
                $this->creerCommande($cid, $pId, $qty, $price, "-$days days", 'PAYEE');
            }
        }

        $commentairesPossibles = [
            "Super produit, je recommande !",
            "Livraison un peu longue mais le tapis est magnifique.",
            "Très déçu par la couleur qui ne correspond pas tout à fait à la photo, dommage.",
            "J'ai commandé ce tapis pour mon salon et je suis globalement satisfait, mais j'ai quelques remarques. D'un côté, la qualité est indéniable, la laine est douce et les motifs sont fidèles aux photos du site. C'est vraiment une pièce artisanale magnifique qui change toute l'ambiance de la pièce. Cependant, la livraison a pris deux semaines de plus que prévu, ce qui était assez frustrant car je l'attendais pour une réception. De plus, l'emballage était un peu déchiré à l'arrivée. Heureusement, le tapis n'était pas taché. Je mets quand même une bonne note pour le produit lui-même, mais le service logistique laisse à désirer. À voir comment il vieillit dans le temps."
        ];

        for ($a = 0; $a < 40; $a++) {
            $this->db->table('avis')->insert([
                'id_client' => $clientIds[array_rand($clientIds)],
                'id_produit' => $produitIds[array_rand($produitIds)],
                'note' => rand(1, 5),
                'commentaire' => $commentairesPossibles[array_rand($commentairesPossibles)],
                'statut_moderation' => (rand(0, 10) > 2) ? 'PUBLIE' : 'REFUSE', 
                'date_publication' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 30) . ' days'))
            ]);
        }
    }

    private function creerUtilisateur($email, $nom, $prenom, $role) {
        $this->db->table('utilisateur')->insert([
            'email' => $email,
            'mot_de_passe' => password_hash('123456', PASSWORD_DEFAULT),
            'nom' => $nom,
            'prenom' => $prenom,
            'role' => $role,
            'date_inscription' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 12) . ' months'))
        ]);
        return $this->db->insertID();
    }

    private function creerProduit($vendeur, $cat, $titre, $prix, $stock, $statut) {
        $data = [
            'id_vendeur' => $vendeur, 
            'id_categorie' => $cat,
            'titre' => $titre, 
            'alias' => url_title($titre, '-', true),
            'description_courte' => "Une pièce unique : $titre.", 
            'description_longue' => "Détails techniques et histoire pour le tapis $titre. Qualité supérieure garantie.",
            'prix' => $prix, 
            'stock_disponible' => $stock,
            'dimensions' => rand(150, 300) . 'x' . rand(200, 400), 
            'statut_produit' => $statut,
            'date_creation' => date('Y-m-d H:i:s', strtotime('-' . rand(1, 100) . ' days'))
        ];
        $this->db->table('produit')->insert($data);
        $id = $this->db->insertID();
        $this->db->table('photo_produit')->insert(['id_produit' => $id, 'nom_fichier' => 'default.jpg', 'ordre_affichage' => 1]);
        return $id;
    }

    private function creerCommande($client, $prod, $qte, $prix, $dateStr, $statut) {
        $dateSQL = date('Y-m-d H:i:s', strtotime($dateStr));
        $total = $qte * $prix;
        $this->db->table('commande')->insert([
            'id_client'       => $client, 
            'reference'       => 'CMD-' . strtoupper(bin2hex(random_bytes(4))),
            'date_commande'   => $dateSQL, 
            'statut'          => $statut, 
            'total_ttc'       => $total, 
            'frais_port'      => 15.00,
            'mode_livraison'  => 'Transporteur Express', 
            'adresse_liv_rue' => rand(1, 150) . ' Rue de la République',
            'adresse_liv_cp'  => str_pad(rand(1000, 95000), 5, '0', STR_PAD_LEFT), 
            'adresse_liv_ville'=> 'Ville-Test', 
            'adresse_liv_pays' => 'France'
        ]);
        $idCmd = $this->db->insertID();
        $this->db->table('ligne_commande')->insert([
            'id_commande'   => $idCmd, 
            'id_produit'    => $prod,
            'quantite'      => $qte, 
            'prix_unitaire' => $prix
        ]);
    }
}