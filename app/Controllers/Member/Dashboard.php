<?php

namespace App\Controllers\Member;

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
        $teamId = session('team_id');
        $userId = session('user_id');

        $registrationModel = new RegistrationModel();
        $scheduleModel = new ScheduleModel();

        $registrationBuilder = $registrationModel
            ->select('registrations.*, ref_tournament_names.tmn_name AS tournament_name, ref_games.game_name, tournaments.competition_type, tournaments.start_at')
            ->join('tournaments', 'tournaments.Tournament_id = registrations.tournament_id')
            ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
            ->join('ref_games', 'ref_games.game_id = tournaments.ref_game_id', 'left');

        if ($teamId) {
            $registrationBuilder->groupStart()->where('registrations.team_id', $teamId)->orWhere('registrations.user_id', $userId)->groupEnd();
        } else {
            $registrationBuilder->where('registrations.user_id', $userId);
        }

        $registrations = $registrationBuilder->orderBy('registrations.created_at', 'DESC')->findAll(5);

        $statusCounts = ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'withdrawn' => 0];
        foreach ($registrations as $registration) {
            if (isset($statusCounts[$registration['status']])) {
                $statusCounts[$registration['status']]++;
            }
        }

        $schedules = [];
        if ($teamId) {
            $schedules = $scheduleModel
                ->select('match_schedules.*, ref_tournament_names.tmn_name AS tournament_name')
                ->select('COALESCE(a.teams_name, pa.username) AS team_a, COALESCE(b.teams_name, pb.username) AS team_b', false)
                ->join('tournaments', 'tournaments.Tournament_id = match_schedules.tournament_id')
                ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
                ->join('teams a', 'a.teams_id = match_schedules.team_a_id', 'left')
                ->join('teams b', 'b.teams_id = match_schedules.team_b_id', 'left')
                ->join('users pa', 'pa.id = match_schedules.player_a_id', 'left')
                ->join('users pb', 'pb.id = match_schedules.player_b_id', 'left')
                ->groupStart()->where('team_a_id', $teamId)->orWhere('team_b_id', $teamId)->orWhere('player_a_id', $userId)->orWhere('player_b_id', $userId)->groupEnd()
                ->orderBy('scheduled_at', 'ASC')
                ->findAll(5);
        }

        return view('member/dashboard', [
            'title' => 'โปรไฟล์สมาชิก',
            'team' => $teamId ? (new TeamModel())->find($teamId) : null,
            'profile' => (new \App\Models\UserModel())->getProfile($userId, session('role')),
            'members' => $teamId ? (new UserModel())->where('team_id', $teamId)->where('role !=', 'admin')->findAll(8) : [],
            'registrations' => $registrations,
            'registrationTotal' => count($registrations),
            'statusCounts' => $statusCounts,
            'schedules' => $schedules,
            'openTournaments' => (new TournamentModel())
                ->select('tournaments.*, ref_tournament_names.tmn_name AS name, ref_games.game_name')
                ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
                ->join('ref_games', 'ref_games.game_id = tournaments.ref_game_id', 'left')
                ->where('status', 'open')->orderBy('start_at', 'ASC')->findAll(4),
            'canRegisterTournament' => session('role') === 'team_manager',
        ]);
    }
}
