<?php

namespace App\Controllers;

use App\Libraries\Rewards;

class RewardsController extends BaseController
{
    public function index()
    {
        $userId  = (int) session()->get('user_id');
        $rewards = new Rewards();

        // Catch up on anything earned outside the web UI (e.g. via the API)
        if ($new = $rewards->check($userId)) {
            session()->setFlashdata('unlocked', $new);
            return redirect()->to('/rewards');
        }

        return view('rewards/index', ['title' => 'Rewards'] + $rewards->summary($userId));
    }
}
