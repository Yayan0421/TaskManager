<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPriorityToTasks extends Migration
{
    public function up()
    {
        $this->forge->addColumn('tasks', [
            'priority' => [
                'type'       => 'ENUM',
                'constraint' => ['low', 'medium', 'high'],
                'default'    => 'medium',
                'after'      => 'status',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('tasks', 'priority');
    }
}
