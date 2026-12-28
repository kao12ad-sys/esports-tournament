<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RegistrationModel;

class Registrations extends BaseController
{
    public function index(): string
    {
        $items = (new RegistrationModel())
            ->select('registrations.*, ref_tournament_names.tmn_name AS tournament_name, ref_games.game_name AS game_name, teams.teams_name AS team_name, users.username AS player_name')
            ->join('tournaments', 'tournaments.Tournament_id = registrations.tournament_id')
            ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
            ->join('ref_games', 'ref_games.game_id = tournaments.ref_game_id', 'left')
            ->join('teams', 'teams.teams_id = registrations.team_id', 'left')
            ->join('users', 'users.id = registrations.user_id', 'left')
            ->orderBy("registrations.status = 'pending'", 'DESC', false)
            ->orderBy('registrations.registrations_id', 'DESC')
            ->findAll();

        return view('admin/registrations/index', ['title' => 'จัดการข้อมูลผู้สมัครแข่งขัน', 'items' => $items]);
    }

    public function show($id)
    {
        $reg = (new RegistrationModel())
            ->select('registrations.*, ref_tournament_names.tmn_name AS tournament_name, ref_games.game_name AS game_name, teams.teams_name AS team_name, users.username AS player_name')
            ->join('tournaments', 'tournaments.Tournament_id = registrations.tournament_id')
            ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
            ->join('ref_games', 'ref_games.game_id = tournaments.ref_game_id', 'left')
            ->join('teams', 'teams.teams_id = registrations.team_id', 'left')
            ->join('users', 'users.id = registrations.user_id', 'left')
            ->where('registrations.registrations_id', $id)
            ->first();

        if (!$reg) {
            return redirect()->to('adminz/registrations')->with('error', 'ไม่พบข้อมูลการสมัคร');
        }

        $team = null;
        $manager = null;
        if ($reg['team_id']) {
            $team = (new \App\Models\TeamModel())->find($reg['team_id']);
            $manager = (new \App\Models\UserModel())
                ->where('team_id', $reg['team_id'])
                ->where('role', 'team_manager')
                ->first();
        }

        $players = (new \App\Models\RegistrationPlayerModel())
            ->select('registration_players.athlete_id, registration_players.is_substitute, registration_players.coach_id, users.username, users.email')
            ->join('users', 'users.id = registration_players.athlete_id')
            ->where('registration_players.registration_id', $id)
            ->findAll();
            
        // Extract coach if available
        $coach = null;
        if (!empty($players) && !empty($players[0]['coach_id'])) {
            $coach = (new \App\Models\UserModel())->find($players[0]['coach_id']);
        }

        return view('admin/registrations/show', [
            'title' => 'รายละเอียดการสมัคร',
            'registration' => $reg,
            'team' => $team,
            'manager' => $manager,
            'players' => $players,
            'coach' => $coach,
        ]);
    }

    public function update($id)
    {
        $status = $this->request->getPost('status');
        $regModel = new RegistrationModel();
        
        $regModel->update($id, [
            'status' => $status,
        ]);
        
        // Auto-close if max_teams reached
        if ($status === 'approved') {
            $reg = $regModel->find($id);
            if ($reg) {
                $tId = $reg['tournament_id'];
                $tModel = new \App\Models\TournamentModel();
                $tournament = $tModel->find($tId);
                
                if ($tournament && !empty($tournament['max_teams'])) {
                    $regCount = $regModel->where('tournament_id', $tId)
                                         ->whereIn('status', ['pending', 'approved'])
                                         ->countAllResults();
                    if ($regCount >= (int)$tournament['max_teams']) {
                        $tModel->update($tId, ['status' => 'closed']);
                    }
                }
            }
        }

        return redirect()->back()->with('success', 'อัปเดตสถานะผู้สมัครแล้ว');
    }
}
