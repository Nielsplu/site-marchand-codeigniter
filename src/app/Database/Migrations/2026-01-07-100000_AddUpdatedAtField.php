<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class AddUpdatedAtField extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'updated_at' => [
                'type'    => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'updated_at');
    }
}
