<?php
 
namespace App\Models;
use CodeIgniter\Model;
 
class TaskModel extends Model
{
    protected $table            = 'tasks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
 
    protected $allowedFields = [
        'title', 'description', 'status', 'priority', 'due_date', 'due_time', 'completed_at', 'user_id',
    ];

    // Keep completed_at in sync with status (used by rewards: streaks, on-time, weekly challenges)
    protected $beforeInsert = ['trackCompletion'];
    protected $beforeUpdate = ['trackCompletion'];

    protected function trackCompletion(array $data): array
    {
        if (! isset($data['data']['status'])) {
            return $data;
        }
        if ($data['data']['status'] !== 'completed') {
            $data['data']['completed_at'] = null;
            return $data;
        }
        // Already completed? keep the original time so editing a finished task doesn't move it
        $ids = (array) ($data['id'] ?? []);
        if ($ids) {
            $row = $this->db->table($this->table)->select('completed_at')->whereIn('id', $ids)->get()->getRowArray();
            if (! empty($row['completed_at'])) {
                return $data;
            }
        }
        $data['data']['completed_at'] = date('Y-m-d H:i:s');
        return $data;
    }

    public const STATUSES   = ['pending', 'in-progress', 'completed'];
    public const PRIORITIES = ['low', 'medium', 'high'];
 
    protected $validationRules = [
        'title'       => 'required|min_length[3]|max_length[255]',
        'description' => 'permit_empty|max_length[1000]',
        'status'      => 'required|in_list[pending,in-progress,completed]',
        'priority'    => 'permit_empty|in_list[low,medium,high]',
        'due_time'    => 'permit_empty|regex_match[/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/]',
    ];

    /** Limit the query to open tasks whose due date (and time, if set) has passed. */
    public function whereOverdue(): static
    {
        $today = date('Y-m-d');
        return $this->where('status !=', 'completed')
            ->groupStart()
                ->where('due_date <', $today)
                ->orGroupStart()->where('due_date', $today)->where('due_time <', date('H:i:s'))->groupEnd()
            ->groupEnd();
    }

    /** Same rule as whereOverdue(), for a single task row. */
    public static function isOverdue(array $task): bool
    {
        if (($task['status'] ?? '') === 'completed' || empty($task['due_date'])) {
            return false;
        }
        $due = $task['due_date'] . ' ' . ($task['due_time'] ?: '23:59:59');
        return strtotime($due) < time();
    }

    /** "Dec 10, 2026 · 3:00 PM" style label (time only when set). */
    public static function dueLabel(array $task, string $dateFormat = 'M d, Y'): string
    {
        if (empty($task['due_date'])) {
            return '';
        }
        $label = date($dateFormat, strtotime($task['due_date']));
        return empty($task['due_time']) ? $label : $label . ' · ' . date('g:i A', strtotime($task['due_time']));
    }
}

