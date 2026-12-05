<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRewards extends Migration
{
    public function up()
    {
        // When a task was marked completed (null while not completed)
        $this->forge->addColumn('tasks', [
            'completed_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'due_time'],
        ]);
        // Best guess for tasks completed before this column existed
        $this->db->query("UPDATE tasks SET completed_at = COALESCE(updated_at, created_at) WHERE status = 'completed'");

        // Unlocked badges and finished weekly challenges (key like "complete_5" or "weekly_done_5@2026-W49")
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'reward_key'  => ['type' => 'VARCHAR', 'constraint' => 64],
            'xp'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'unlocked_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'reward_key']); // each reward can only be earned once
        $this->forge->createTable('user_rewards');
    }

    public function down()
    {
        $this->forge->dropTable('user_rewards');
        $this->forge->dropColumn('tasks', 'completed_at');
    }
}
