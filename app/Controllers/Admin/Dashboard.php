<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RegistrationModel;
use App\Models\ScheduleModel;
use App\Models\TeamModel;
use App\Models\TournamentModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $tournamentModel = new TournamentModel();
        $teamModel = new TeamModel();
        $userModel = new UserModel();
        $registrationModel = new RegistrationModel();
        $scheduleModel = new ScheduleModel();

        return view('admin/dashboard', [
            'title' => 'Dashboard',
            'counts' => [
                'การแข่งขันทั้งหมด' => $tournamentModel->countAllResults(),
                'ทีมทั้งหมด' => $teamModel->countAllResults(),
                'สมาชิกทั้งหมด' => $userModel->where('role !=', 'admin')->countAllResults(),
                'ผู้สมัครแข่งขัน' => $registrationModel->countAllResults(),
                'ตารางแข่งขัน' => $scheduleModel->countAllResults(),
                'รออนุมัติ' => $registrationModel->where('status', 'pending')->countAllResults(),
            ],
            'tournaments' => $tournamentModel->getTournamentsWithRefs(),
            'registrations' => $registrationModel
                ->select('registrations.*, ref_tournament_names.tmn_name AS tournament_name, teams.teams_name AS team_name, users.username AS player_name')
                ->join('tournaments', 'tournaments.Tournament_id = registrations.tournament_id')
                ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
                ->join('teams', 'teams.teams_id = registrations.team_id', 'left')
                ->join('users', 'users.id = registrations.user_id', 'left')
                ->orderBy('registrations.created_at', 'DESC')
                ->findAll(5),
            'schedules' => $scheduleModel
                ->select('match_schedules.*, ref_tournament_names.tmn_name AS tournament_name, a.teams_name AS team_a, b.teams_name AS team_b')
                ->join('tournaments', 'tournaments.Tournament_id = match_schedules.tournament_id')
                ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
                ->join('teams a', 'a.teams_id = match_schedules.team_a_id', 'left')
                ->join('teams b', 'b.teams_id = match_schedules.team_b_id', 'left')
                ->orderBy('scheduled_at', 'ASC')
                ->findAll(5),
        ]);
    }
}
