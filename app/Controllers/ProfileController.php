<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    private function currentUser(): array
    {
        $user = (new UserModel())->find((int) session()->get('user_id'));
        if (! $user) {
            // Account no longer exists: end the stale session
            session()->destroy();
            throw new \CodeIgniter\HTTP\Exceptions\RedirectException('/login');
        }
        return $user;
    }

    private function back(array $errors, string $anchor)
    {
        return redirect()->to('/profile#' . $anchor)->withInput()->with('errors', $errors);
    }

    public function index()
    {
        $user  = $this->currentUser();
        session()->set('user_avatar', $user['avatar'] ?? null); // keep navbar in sync for older sessions
        $stats = ['total' => 0, 'completed' => 0];
        foreach ((new TaskModel())->builder()->select('status, COUNT(*) AS n')->where('user_id', $user['id'])
            ->groupBy('status')->get()->getResultArray() as $row) {
            $stats['total'] += (int) $row['n'];
            if ($row['status'] === 'completed') {
                $stats['completed'] = (int) $row['n'];
            }
        }

        return view('profile/index', [
            'title'             => 'Profile',
            'user'              => $user,
            'stats'             => $stats,
            'rate'              => $stats['total'] ? (int) round($stats['completed'] / $stats['total'] * 100) : 0,
            'newToken'          => session()->getFlashdata('new_token'),
            'fieldErrorsInline' => true,
        ]);
    }

    /** POST /profile: update name and email */
    public function update()
    {
        $user  = $this->currentUser();
        $rules = [
            'name'  => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email|max_length[255]|is_unique[users.email,id,' . $user['id'] . ']',
        ];
        $messages = [
            'name'  => ['required' => 'Please enter your name.', 'min_length' => 'Name must be at least 2 characters.', 'max_length' => 'Name is too long.'],
            'email' => ['required' => 'Please enter your email.', 'valid_email' => 'Please enter a valid email address.', 'is_unique' => 'Another account already uses this email.', 'max_length' => 'Email is too long.'],
        ];
        if (! $this->validate($rules, $messages)) {
            return $this->back($this->validator->getErrors(), 'details');
        }

        $name = trim((string) $this->request->getPost('name'));
        (new UserModel())->update($user['id'], ['name' => $name, 'email' => trim((string) $this->request->getPost('email'))]);
        session()->set('user_name', $name);

        return redirect()->to('/profile#details')->with('message', 'Profile updated.');
    }

    /** POST /profile/password */
    public function password()
    {
        $user  = $this->currentUser();
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];
        $messages = [
            'current_password' => ['required' => 'Please enter your current password.'],
            'new_password'     => ['required' => 'Please enter a new password.', 'min_length' => 'New password must be at least 6 characters.'],
            'confirm_password' => ['required' => 'Please confirm your new password.', 'matches' => 'Passwords do not match.'],
        ];
        if (! $this->validate($rules, $messages)) {
            return $this->back($this->validator->getErrors(), 'security');
        }
        if (! password_verify((string) $this->request->getPost('current_password'), $user['password'])) {
            return $this->back(['current_password' => 'Current password is incorrect.'], 'security');
        }

        // UserModel hashes the password in its beforeUpdate callback
        (new UserModel())->update($user['id'], ['password' => $this->request->getPost('new_password')]);
        session()->regenerate();

        return redirect()->to('/profile#security')->with('message', 'Password changed.');
    }

    /** POST /profile/token: create a new API token (replaces the old one) and show it once */
    public function token()
    {
        $user  = $this->currentUser();
        $token = bin2hex(random_bytes(32));
        (new UserModel())->update($user['id'], ['api_token' => hash('sha256', $token)]);

        return redirect()->to('/profile#api')
            ->with('new_token', $token)
            ->with('message', 'New API token created. Copy it now: it will not be shown again.');
    }

    /** POST /profile/token/revoke */
    public function revokeToken()
    {
        $user = $this->currentUser();
        (new UserModel())->update($user['id'], ['api_token' => null]);

        return redirect()->to('/profile#api')->with('message', 'API token revoked. Apps using it can no longer access your tasks.');
    }

    /** POST /profile/avatar: upload a new profile picture */
    public function avatar()
    {
        $user = $this->currentUser();

        // Files over PHP's upload_max_filesize arrive with an error code, and requests over
        // post_max_size arrive with no files at all: both mean "too big", not "no file".
        $upload = $this->request->getFile('avatar');
        $tooBig = ($upload && in_array($upload->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true))
            || (! $upload && empty($_FILES) && (int) $this->request->getServer('CONTENT_LENGTH') > (int) ini_get('post_max_size') * 1024 * 1024);
        if ($tooBig) {
            return $this->back(['avatar' => 'Image is too large (max 2 MB).'], 'photo');
        }

        $rules = [
            'avatar' => 'uploaded[avatar]|is_image[avatar]|mime_in[avatar,image/jpeg,image/png,image/webp,image/gif]'
                . '|ext_in[avatar,jpg,jpeg,png,webp,gif]|max_size[avatar,2048]|max_dims[avatar,6000,6000]',
        ];
        $messages = ['avatar' => [
            'uploaded' => 'Please choose an image to upload.',
            'is_image' => 'That file is not a valid image.',
            'mime_in'  => 'Use a JPG, PNG, WebP or GIF image.',
            'ext_in'   => 'Use a JPG, PNG, WebP or GIF image.',
            'max_size' => 'Image is too large (max 2 MB).',
            'max_dims' => 'Image dimensions are too large.',
        ]];
        if (! $this->validate($rules, $messages)) {
            return $this->back($this->validator->getErrors(), 'photo');
        }

        $file = $this->request->getFile('avatar');
        if (! is_dir(UserModel::AVATAR_DIR)) {
            mkdir(UserModel::AVATAR_DIR, 0755, true);
        }

        // Re-encode to a 256x256 WebP: strips metadata and anything hidden in the original file,
        // and the random name means the stored file name is never user-controlled.
        $name = bin2hex(random_bytes(16)) . '.webp';
        try {
            service('image', 'gd')->withFile($file->getTempName())
                ->fit(256, 256, 'center')
                ->convert(IMAGETYPE_WEBP)
                ->save(UserModel::AVATAR_DIR . $name, 85);
        } catch (\Throwable $e) {
            log_message('error', 'Avatar processing failed: ' . $e->getMessage());
            return $this->back(['avatar' => 'Could not process that image. Try a different one.'], 'photo');
        }

        $this->deleteAvatarFile($user['avatar'] ?? null);
        (new UserModel())->update($user['id'], ['avatar' => $name]);
        session()->set('user_avatar', $name);

        return redirect()->to('/profile#photo')->with('message', 'Profile photo updated.');
    }

    /** POST /profile/avatar/remove */
    public function removeAvatar()
    {
        $user = $this->currentUser();
        $this->deleteAvatarFile($user['avatar'] ?? null);
        (new UserModel())->update($user['id'], ['avatar' => null]);
        session()->remove('user_avatar');

        return redirect()->to('/profile#photo')->with('message', 'Profile photo removed.');
    }

    private function deleteAvatarFile(?string $file): void
    {
        // basename() so a bad DB value can never point outside the avatar folder
        if ($file && is_file($path = UserModel::AVATAR_DIR . basename($file))) {
            @unlink($path);
        }
    }

    /** POST /profile/delete: delete the account and all its tasks (needs the password) */
    public function delete()
    {
        $user = $this->currentUser();
        if (! password_verify((string) $this->request->getPost('delete_password'), $user['password'])) {
            return $this->back(['delete_password' => 'Password is incorrect. Your account was not deleted.'], 'danger');
        }

        $db = db_connect();
        $db->transStart();
        $db->table('tasks')->where('user_id', $user['id'])->delete();
        $db->table('user_rewards')->where('user_id', $user['id'])->delete();
        $db->table('users')->where('id', $user['id'])->delete();
        $db->transComplete();

        if (! $db->transStatus()) {
            return $this->back(['delete_password' => 'Something went wrong. Your account was not deleted.'], 'danger');
        }

        $this->deleteAvatarFile($user['avatar'] ?? null);
        session()->destroy();
        return redirect()->to('/');
    }
}
