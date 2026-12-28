<?php

namespace App\Controllers\Member;

use App\Controllers\BaseController;
use App\Models\RegistrationModel;
use App\Models\ScheduleModel;

class Reports extends BaseController
{
    public function index(): string
    {
        $teamId = session('team_id');

        return view('member/reports', [
            'title' => 'รายงานทีม',
            'registrations' => $teamId ? (new RegistrationModel())
                ->select('registrations.*, ref_tournament_names.tmn_name AS tournament_name')
                ->join('tournaments', 'tournaments.Tournament_id = registrations.tournament_id')
                ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
                ->where('team_id', $teamId)
                ->findAll() : [],
            'schedules' => $teamId ? (new ScheduleModel())
                ->groupStart()->where('team_a_id', $teamId)->orWhere('team_b_id', $teamId)->orWhere('player_a_id', session('user_id'))->orWhere('player_b_id', session('user_id'))->groupEnd()
                ->orderBy('scheduled_at', 'ASC')
                ->findAll() : [],
        ]);
    }
}
