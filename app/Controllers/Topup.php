<?php namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PackageModel;
use App\Models\TransactionModel;
use App\Models\GameModel;

class Topup extends BaseController
{
    public function create()
    {
        $session = session();
        $userModel = new UserModel();
        $transModel = new TransactionModel();
        $packModel = new PackageModel();
        $gameModel = new GameModel();

        $post = $this->request->getPost();

        // ensure required
        if (!isset($post['package_id']) || !isset($post['player_id'])) {
            return $this->response->setJSON(['error'=>'Missing data'])->setStatusCode(400);
        }

        // get package
        $pkg = $packModel->find((int)$post['package_id']);
        if (!$pkg) return $this->response->setJSON(['error'=>'Package not found'])->setStatusCode(404);

        // ensure user: if not logged in, create guest user and set session
        if (!$session->get('user_id')) {
            $guest = [
                'username' => 'guest'.time(),
                'email' => null,
                'password' => null,
                'role_id' => 2,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $userModel->insert($guest);
            $uid = $userModel->getInsertID();
            $session->set('user_id', $uid);
            $session->set('username', $guest['username']);
            $session->set('role','user');
        }
        $user_id = $session->get('user_id');

        // create transaction
        $transData = [
            'user_id' => $user_id,
            'package_id' => $pkg['id'],
            'game_id' => $pkg['game_id'],
            'player_id' => $post['player_id'],
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $transModel->insert($transData);
        $tid = $transModel->getInsertID();

        return $this->response->setJSON([
            'success'=>true,
            'transaction_id' => $tid,
            'message' => 'Transaksi dibuat. ID:'.$tid
        ]);
    }
}
