<?php

namespace App\Controllers;

use App\Models\TournamentModel;

class Home extends BaseController
{
    public function index()
    {
        $tournamentModel = new TournamentModel();
        // Fetch only open tournaments
        $data['tournaments'] = $tournamentModel->getTournamentsWithRefs('open');
        
        $data['title'] = 'Galactic | eSports and Gaming HTML5 Template';
        return view('public/home', $data);
    }

    public function tournaments(): string
    {
        return view('public/tournaments', [
            'title' => 'รายการแข่งขัน',
            'tournaments' => (new TournamentModel())->getTournamentsWithRefs(),
        ]);
    }

    public function show(int $id): string
    {
        $tournament = (new TournamentModel())->getTournamentWithRefs($id);
        if (! $tournament) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('public/tournament_show', [
            'title' => $tournament['name'],
            'tournament' => $tournament,
        ]);
    }
}
