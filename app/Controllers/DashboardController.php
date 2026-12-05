<?php

namespace App\Controllers;

use App\Models\TaskModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');
        $today  = date('Y-m-d');
        $inWeek = date('Y-m-d', strtotime('+7 days'));
        $tasks  = new TaskModel();

        // Status counts
        $status = array_fill_keys(TaskModel::STATUSES, 0);
        foreach ($tasks->builder()->select('status, COUNT(*) AS n')->where('user_id', $userId)
            ->groupBy('status')->get()->getResultArray() as $row) {
            $status[$row['status']] = (int) $row['n'];
        }
        $total = array_sum($status);

        // Open (not completed) tasks by priority
        $priority = ['high' => 0, 'medium' => 0, 'low' => 0];
        foreach ($tasks->builder()->select('priority, COUNT(*) AS n')->where('user_id', $userId)
            ->where('status !=', 'completed')->groupBy('priority')->get()->getResultArray() as $row) {
            $priority[$row['priority']] = (int) $row['n'];
        }

        // Tasks created per day, last 7 days (zero-filled)
        $created = [];
        for ($i = 6; $i >= 0; $i--) {
            $created[date('Y-m-d', strtotime("-{$i} days"))] = 0;
        }
        foreach ($tasks->builder()->select('DATE(created_at) AS d, COUNT(*) AS n')->where('user_id', $userId)
            ->where('created_at >=', array_key_first($created) . ' 00:00:00')
            ->groupBy('d')->get()->getResultArray() as $row) {
            if (isset($created[$row['d']])) {
                $created[$row['d']] = (int) $row['n'];
            }
        }

        $open = static fn () => (new TaskModel())->where('user_id', $userId)->where('status !=', 'completed');
        // Due date/time still ahead: later days, or today with no time / a time not yet passed
        $notYetDue = static fn (TaskModel $m) => $m->groupStart()
            ->where('due_date >', $today)
            ->orGroupStart()->where('due_date', $today)
                ->groupStart()->where('due_time IS NULL')->orWhere('due_time >=', date('H:i:s'))->groupEnd()
            ->groupEnd()
        ->groupEnd();

        return view('dashboard/index', [
            'title'     => 'Dashboard',
            'today'     => $today,
            'status'    => $status,
            'total'     => $total,
            'rate'      => $total ? (int) round($status['completed'] / $total * 100) : 0,
            'priority'  => $priority,
            'created'   => $created,
            'overdue'   => $open()->whereOverdue()->orderBy('due_date', 'ASC')->orderBy('due_time', 'ASC')->findAll(5),
            'overdueN'  => $open()->whereOverdue()->countAllResults(),
            'dueToday'  => $notYetDue($open()->where('due_date', $today))->countAllResults(),
            'upcoming'  => $notYetDue($open()->where('due_date <=', $inWeek))
                ->orderBy('due_date', 'ASC')->orderBy('due_time IS NULL', '', false)->orderBy('due_time', 'ASC')
                ->orderBy("FIELD(priority, 'high', 'medium', 'low')", '', false)->findAll(6),
            'urgent'    => $open()->where('priority', 'high')
                ->orderBy('due_date IS NULL', '', false)->orderBy('due_date', 'ASC')->orderBy('due_time', 'ASC')->findAll(5),
            'recent'    => (new TaskModel())->where('user_id', $userId)->orderBy('updated_at', 'DESC')->findAll(5),
            'rewards'   => (new \App\Libraries\Rewards())->summary($userId),
        ]);
    }
}
