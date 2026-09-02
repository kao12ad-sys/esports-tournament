<?php

namespace App\Controllers;

use App\Models\TournamentModel;

class Home extends BaseController
{
    public function index(): string
    {
        $tournaments = (new TournamentModel())
            ->where('status', 'open')
            ->orderBy('start_at', 'ASC')
            ->findAll(3);

        return view('public/home', [
            'title' => 'National Esports Tournament',
            'tournaments' => $tournaments,
        ]);
    }

    public function tournaments(): string
    {
        return view('public/tournaments', [
            'title' => 'รายการแข่งขัน',
            'tournaments' => (new TournamentModel())->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function show(int $id): string
    {
        $tournament = (new TournamentModel())->find($id);
        if (! $tournament) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('public/tournament_show', [
            'title' => $tournament['name'],
            'tournament' => $tournament,
        ]);
    }
}
