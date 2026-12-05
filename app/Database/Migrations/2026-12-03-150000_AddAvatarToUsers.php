<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAvatarToUsers extends Migration
{
    public function up()
    {
        // File name inside public/uploads/avatars/ (e.g. "3f9a...c1.webp")
        $this->forge->addColumn('users', [
            'avatar' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true, 'after' => 'email'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'avatar');
    }
}
