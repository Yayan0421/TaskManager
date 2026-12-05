<?php

namespace App\Controllers;

use App\Models\TaskModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class TaskController extends BaseController
{
    protected $taskModel;

    private const PER_PAGE = 8;

    private const SORTS = [
        'newest'   => 'Newest first',
        'oldest'   => 'Oldest first',
        'due'      => 'Due date',
        'priority' => 'Priority',
    ];

    public function __construct()
    {
        $this->taskModel = new TaskModel();
    }

    /** The logged-in user's task, or a 404 (other users' tasks look like they don't exist). */
    private function findOwnTask($id): array
    {
        $task = $this->taskModel->find($id);
        if (! $task || $task['user_id'] != session()->get('user_id')) {
            throw new PageNotFoundException('Task not found.');
        }
        return $task;
    }

    /** Unlock any newly earned rewards and queue them for the celebration popup. */
    private function checkRewards(): void
    {
        $new = (new \App\Libraries\Rewards())->check((int) session()->get('user_id'));
        if ($new) {
            session()->setFlashdata('unlocked', $new);
        }
    }

    private function rules(): array
    {
        return [
            'title'       => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[1000]',
            'status'      => 'required|in_list[pending,in-progress,completed]',
            'priority'    => 'required|in_list[low,medium,high]',
            'due_date'    => 'required_with[due_time]|permit_empty|valid_date[Y-m-d]',
            'due_time'    => 'permit_empty|regex_match[/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/]',
        ];
    }

    private function messages(): array
    {
        return [
            'title'       => ['required' => 'Please enter a title.', 'min_length' => 'Title must be at least 3 characters.', 'max_length' => 'Title is too long (max 255 characters).'],
            'description' => ['max_length' => 'Description is too long (max 1000 characters).'],
            'status'      => ['required' => 'Please choose a status.', 'in_list' => 'Please choose a valid status.'],
            'priority'    => ['required' => 'Please choose a priority.', 'in_list' => 'Please choose a valid priority.'],
            'due_date'    => ['valid_date' => 'Please enter a valid date.', 'required_with' => 'Pick a due date for this time.'],
            'due_time'    => ['regex_match' => 'Please enter a valid time.'],
        ];
    }

    private function postedTask(): array
    {
        return [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
            'priority'    => $this->request->getPost('priority'),
            'due_date'    => $this->request->getPost('due_date') ?: null,
            'due_time'    => $this->request->getPost('due_time') ?: null,
        ];
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $today  = date('Y-m-d');

        // Filters from the query string, whitelisted
        $q        = trim((string) $this->request->getGet('q'));
        $status   = $this->request->getGet('status');
        $priority = $this->request->getGet('priority');
        $sort     = $this->request->getGet('sort');
        $overdue  = $this->request->getGet('overdue') === '1';

        $status   = in_array($status, TaskModel::STATUSES, true) ? $status : '';
        $priority = in_array($priority, TaskModel::PRIORITIES, true) ? $priority : '';
        $sort     = array_key_exists($sort ?? '', self::SORTS) ? $sort : 'newest';

        // Stats for the cards (all of the user's tasks, ignoring filters)
        $stats = ['total' => 0, 'pending' => 0, 'in-progress' => 0, 'completed' => 0];
        $rows  = $this->taskModel->builder()
            ->select('status, COUNT(*) AS n')->where('user_id', $userId)->groupBy('status')
            ->get()->getResultArray();
        foreach ($rows as $row) {
            $stats[$row['status']] = (int) $row['n'];
            $stats['total'] += (int) $row['n'];
        }
        $stats['overdue'] = $this->taskModel->where('user_id', $userId)->whereOverdue()->countAllResults();

        // Filtered list
        $this->taskModel->where('user_id', $userId);
        if ($q !== '') {
            $this->taskModel->groupStart()->like('title', $q)->orLike('description', $q)->groupEnd();
        }
        if ($status !== '') {
            $this->taskModel->where('status', $status);
        }
        if ($priority !== '') {
            $this->taskModel->where('priority', $priority);
        }
        if ($overdue) {
            $this->taskModel->whereOverdue();
        }
        match ($sort) {
            'oldest'   => $this->taskModel->orderBy('created_at', 'ASC'),
            'due'      => $this->taskModel->orderBy('due_date IS NULL', '', false)->orderBy('due_date', 'ASC')
                ->orderBy('due_time IS NULL', '', false)->orderBy('due_time', 'ASC'),
            'priority' => $this->taskModel->orderBy("FIELD(priority, 'high', 'medium', 'low')", '', false)
                ->orderBy('due_date', 'ASC')->orderBy('due_time', 'ASC'),
            default    => $this->taskModel->orderBy('created_at', 'DESC'),
        };
        $this->taskModel->orderBy('id', 'DESC');

        return view('tasks/index', [
            'tasks'     => $this->taskModel->paginate(self::PER_PAGE),
            'pager'     => $this->taskModel->pager,
            'stats'     => $stats,
            'filters'   => compact('q', 'status', 'priority', 'sort', 'overdue'),
            'sorts'     => self::SORTS,
            'filtering' => $q !== '' || $status !== '' || $priority !== '' || $overdue,
            'today'     => $today,
            'title'     => 'My Tasks',
        ]);
    }

    public function show($id)
    {
        $task = $this->findOwnTask($id);
        return view('tasks/show', ['task' => $task, 'title' => $task['title']]);
    }

    public function create()
    {
        return view('tasks/create', ['title' => 'New Task', 'fieldErrorsInline' => true]);
    }

    public function store()
    {
        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        $this->taskModel->save($this->postedTask() + ['user_id' => session()->get('user_id')]);
        $this->checkRewards();
        return redirect()->to('/tasks')->with('message', 'Task created successfully.');
    }

    public function edit($id)
    {
        return view('tasks/edit', ['task' => $this->findOwnTask($id), 'title' => 'Edit Task', 'fieldErrorsInline' => true]);
    }

    public function update($id)
    {
        $this->findOwnTask($id);

        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        $this->taskModel->update($id, $this->postedTask());
        $this->checkRewards();
        return redirect()->to('/tasks')->with('message', 'Task updated successfully.');
    }

    /** POST /tasks/status/{id}: quick status change from the list. */
    public function status($id)
    {
        $task   = $this->findOwnTask($id);
        $status = $this->request->getPost('status');

        if (! in_array($status, TaskModel::STATUSES, true)) {
            return redirect()->back()->with('errors', ['Invalid status.']);
        }
        $this->taskModel->update($id, ['status' => $status]);
        $this->checkRewards();

        $label = $status === 'completed' ? 'marked as completed' : 'moved to ' . $status;
        return redirect()->back()->with('message', '"' . $task['title'] . '" ' . $label . '.');
    }

    public function delete($id)
    {
        $this->findOwnTask($id);
        $this->taskModel->delete($id);
        return redirect()->to('/tasks')->with('message', 'Task deleted successfully.');
    }
}
