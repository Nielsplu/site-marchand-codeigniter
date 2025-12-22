<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JeuDeDonnees extends Seeder
{
    public function run()
    {
       
        $dataUser = [
            'email'        => 'vendeur@tapis.com',
            'mot_de_passe' => password_hash('123456', PASSWORD_DEFAULT),
            'nom'          => 'Marchand',
            'prenom'       => 'Pierre',
            'date_inscription' => date('Y-m-d H:i:s')
        ];
        $this->db->table('utilisateur')->insert($dataUser);
        $idUser = $this->db->insertID();

        $this->db->table('vendeur')->insert([
            'id_utilisateur' => $idUser,
            'nom_boutique'   => 'Tapis d\'Orient',
            'siret'          => '12345678901234',
            'statut'         => 'VALIDE'
        ]);
        $idVendeur = $this->db->insertID();

        $this->db->table('categorie')->insert([
            'nom' => 'Salon Moderne',
            'description' => 'Des tapis pour votre salon.'
        ]);
        $idCat = $this->db->insertID();

        for ($i = 1; $i <= 5; $i++) {
            $this->db->table('produit')->insert([
                'id_vendeur'        => $idVendeur,
                'id_categorie'      => $idCat,
                'titre'             => "Tapis Persan n°$i",
                'description_courte'=> "Un superbe tapis rouge",
                'description_longue'=> "Lorem ipsum dolor sit amet...",
                'prix'              => rand(50, 500) . '.99',
                'stock_disponible'  => rand(1, 10),
                'dimensions'        => '200x300',
                'statut_produit'    => 'APPROUVE',
                'date_creation'     => date('Y-m-d H:i:s')
            ]);
        }
    }
}