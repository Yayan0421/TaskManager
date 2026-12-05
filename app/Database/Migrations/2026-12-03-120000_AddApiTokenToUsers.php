<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddApiTokenToUsers extends Migration
{
    public function up()
    {
        // Stores a SHA-256 hash of the API token, never the token itself.
        $this->forge->addColumn('users', [
            'api_token' => ['type' => 'CHAR', 'constraint' => 64, 'null' => true, 'unique' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'api_token');
    }
}
