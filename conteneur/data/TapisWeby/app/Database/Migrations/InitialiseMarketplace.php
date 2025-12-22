<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class InitialiseMarketplace extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_utilisateur'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'email'             => ['type' => 'VARCHAR', 'constraint' => 255, 'unique' => true],
            'mot_de_passe_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'nom'               => ['type' => 'VARCHAR', 'constraint' => 100],
            'prenom'            => ['type' => 'VARCHAR', 'constraint' => 100],
            'date_inscription'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_utilisateur', true);
        $this->forge->createTable('utilisateur');

        $this->forge->addField([
            'id_client' =>   ['type' => 'INT',]
        ])
    }
}