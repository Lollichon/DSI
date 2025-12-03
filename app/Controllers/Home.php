<?php namespace App\Controllers;

use App\Models\GameModel;
use App\Models\PackageModel;

class Home extends BaseController
{
    public function index()
    {
        $gameModel = new GameModel();
        $packModel = new PackageModel();

        $games = $gameModel->findAll();
        return view('home', [
            'games' => $games
        ]);
    }
}
