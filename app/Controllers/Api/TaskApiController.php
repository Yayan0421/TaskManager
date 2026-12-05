<?php

namespace App\Controllers\Api;

use App\Models\TaskModel;
use CodeIgniter\RESTful\ResourceController;

/**
 * All routes pass through the "apiauth" filter, so every action is limited
 * to the tasks of the user who owns the Bearer token.
 */
class TaskApiController extends ResourceController
{
    protected $modelName = TaskModel::class;
    protected $format    = 'json';

    /** Id of the authenticated user (set by ApiAuthFilter). */
    private function userId(): int
    {
        return (int) $this->request->getHeaderLine('X-Auth-User-Id');
    }

    /** The user's own task, or null (other users' tasks look like "not found"). */
    private function findOwnTask($id): ?array
    {
        return $this->model->where('user_id', $this->userId())->find($id);
    }

    public function index()
    {
        return $this->respond($this->model->where('user_id', $this->userId())->findAll());
    }

    public function show($id = null)
    {
        $task = $this->findOwnTask($id);
        return $task ? $this->respond($task) : $this->failNotFound('Task not found.');
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? [];
        unset($data['id']);
        $data['user_id'] = $this->userId(); // owner always comes from the token, not the body

        if (! $this->model->insert($data)) {
            return $this->failValidationErrors($this->model->errors());
        }
        $data['id'] = $this->model->getInsertID();
        $data['unlocked_rewards'] = (new \App\Libraries\Rewards())->check($this->userId());
        return $this->respondCreated($data, 'Task created.');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true) ?? [];
        unset($data['id'], $data['user_id']); // can't move a task to another user

        if (! $this->findOwnTask($id)) {
            return $this->failNotFound('Task not found.');
        }
        if ($data === []) {
            return $this->failValidationErrors(['body' => 'Send at least one field to update.']);
        }
        if (! $this->model->update($id, $data)) {
            return $this->failValidationErrors($this->model->errors());
        }
        return $this->respond([
            'id'               => $id,
            'message'          => 'Task updated.',
            'unlocked_rewards' => (new \App\Libraries\Rewards())->check($this->userId()),
        ]);
    }

    /**
     * POST /api/tasks/email
     * Body: {"to": "someone@gmail.com"}  Sends the authenticated user's tasks.
     */
    public function email()
    {
        $data = $this->request->getJSON(true) ?? [];

        if (! $this->validateData($data, ['to' => 'required|valid_email'])) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $tasks = $this->model->where('user_id', $this->userId())->orderBy('due_date', 'ASC')->orderBy('due_time', 'ASC')->findAll();

        if ($tasks === []) {
            return $this->failNotFound('No tasks to send.');
        }

        $rows = '';
        foreach ($tasks as $i => $task) {
            $rows .= '<tr>'
                . '<td>' . ($i + 1) . '</td>'
                . '<td>' . esc($task['title']) . '</td>'
                . '<td>' . esc($task['status']) . '</td>'
                . '<td>' . esc(TaskModel::dueLabel($task) ?: '-') . '</td>'
                . '</tr>';
        }
        $body = '<h2>Task List</h2>'
            . '<table border="1" cellpadding="6" cellspacing="0">'
            . '<tr><th>#</th><th>Title</th><th>Status</th><th>Due Date</th></tr>'
            . $rows . '</table>';

        $email = service('email');
        $email->setTo($data['to']);
        $email->setSubject('Your Tasks (' . count($tasks) . ')');
        $email->setMessage($body);

        if (! $email->send(false)) {
            log_message('error', $email->printDebugger(['headers']));
            return $this->failServerError('Email not sent. Check SMTP settings in .env and writable/logs.');
        }

        return $this->respond(['message' => 'Email sent.', 'to' => $data['to'], 'count' => count($tasks)]);
    }

    public function delete($id = null)
    {
        if (! $this->findOwnTask($id)) {
            return $this->failNotFound('Task not found.');
        }
        $this->model->delete($id);
        return $this->respondDeleted(['id' => $id, 'message' => 'Task deleted.']);
    }
}
