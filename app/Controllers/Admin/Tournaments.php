<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TournamentModel;

class Tournaments extends BaseController
{
    private TournamentModel $model;

    public function __construct()
    {
        $this->model = new TournamentModel();
    }

    public function getGamePlayers($gameId)
    {
        $db = \Config\Database::connect();
        $game = $db->table('ref_games')->where('game_id', (int)$gameId)->get()->getRowArray();
        if (!$game) {
            return $this->response->setJSON(['active_players' => 0, 'substitute_players' => 0]);
        }
        return $this->response->setJSON([
            'active_players'     => (int)$game['active_players'],
            'substitute_players' => (int)$game['substitute_players'],
        ]);
    }

    public function index(): string
    {
        return view('admin/tournaments/index', [
            'title' => 'จัดการข้อมูลการแข่งขัน', 
            'items' => $this->model->getTournamentsWithRefs()
        ]);
    }

    private function getReferenceData()
    {
        $db = \Config\Database::connect();
        return [
            'ref_tournament_names' => $db->table('ref_tournament_names')->get()->getResultArray(),
            'ref_games'            => $db->table('ref_games')->get()->getResultArray(),
            'ref_levels'           => $db->table('ref_levels')->get()->getResultArray(),
            'ref_formats'          => $db->table('ref_formats')->get()->getResultArray(),
            'ref_statuses'         => $db->table('ref_statuses')->get()->getResultArray(),
        ];
    }

    public function new(): string
    {
        $data = ['title' => 'เพิ่มการแข่งขัน', 'item' => []];
        return view('admin/tournaments/form', array_merge($data, $this->getReferenceData()));
    }

    public function create()
    {
        $data = $this->request->getPost([
            'ref_tournament_name_id', 'ref_game_id', 'competition_type', 'division', 'application_criteria',
            'rules', 'ref_format_id', 'venue', 'registration_open_at', 'registration_close_at', 'max_teams',
            'start_at', 'end_at', 'status', 'ref_level_id',
        ]);

        if (! $this->model->insert($data)) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $this->model->errors()));
        }

        return redirect()->to('/adminz/tournaments')->with('success', 'บันทึกข้อมูลการแข่งขันแล้ว');
    }

    public function edit($id): string
    {
        $data = ['title' => 'แก้ไขการแข่งขัน', 'item' => $this->model->find($id)];
        return view('admin/tournaments/form', array_merge($data, $this->getReferenceData()));
    }

    public function update($id)
    {
        $data = $this->request->getPost([
            'ref_tournament_name_id', 'ref_game_id', 'competition_type', 'division', 'application_criteria',
            'rules', 'ref_format_id', 'venue', 'registration_open_at', 'registration_close_at', 'max_teams',
            'start_at', 'end_at', 'status', 'ref_level_id',
        ]);

        if (! $this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $this->model->errors()));
        }

        return redirect()->to('/adminz/tournaments')->with('success', 'อัปเดตข้อมูลการแข่งขันแล้ว');
    }

    public function delete($id)
    {
        if (session('role') === 'staff') {
            return redirect()->back()->with('error', 'บัญชี Staff ไม่มีสิทธิ์ลบข้อมูล');
        }

        $this->model->delete($id);

        return redirect()->to('/adminz/tournaments')->with('success', 'ลบข้อมูลแล้ว');
    }
}
