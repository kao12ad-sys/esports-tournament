<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RegistrationModel;
use App\Models\RegistrationPlayerModel;
use App\Models\ScheduleModel;
use App\Models\TeamModel;
use App\Models\TournamentModel;

class Schedules extends BaseController
{
    private ScheduleModel $model;

    public function __construct()
    {
        $this->model = new ScheduleModel();
    }

    public function index(): string
    {
        $items = $this->model
            ->select('match_schedules.*, ref_tournament_names.tmn_name AS tournament_name')
            ->select('COALESCE(a.teams_name, pa.username) AS team_a, COALESCE(b.teams_name, pb.username) AS team_b', false)
            ->join('tournaments', 'tournaments.Tournament_id = match_schedules.tournament_id')
            ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
            ->join('teams a', 'a.teams_id = match_schedules.team_a_id', 'left')
            ->join('teams b', 'b.teams_id = match_schedules.team_b_id', 'left')
            ->join('users pa', 'pa.id = match_schedules.player_a_id', 'left')
            ->join('users pb', 'pb.id = match_schedules.player_b_id', 'left')
            ->orderBy('scheduled_at', 'ASC')
            ->findAll();

        return view('admin/schedules/index', [
            'title' => 'จัดการข้อมูลตารางแข่งขัน',
            'items' => $items,
            'teams' => (new TeamModel())->findAll(),
            'tournaments' => (new TournamentModel())->getTournamentsWithRefs(),
        ]);
    }

    
    public function generateBracket()
    {
        $tournamentId = (int) $this->request->getPost('tournament_id');
        if (! $tournamentId) {
            return redirect()->back()->with('error', 'กรุณาเลือกการแข่งขัน');
        }

        $tournament = (new TournamentModel())->find($tournamentId);
        if (! $tournament) {
            return redirect()->back()->with('error', 'ไม่พบข้อมูลการแข่งขัน');
        }

        // เฉพาะ Single Elimination (ref_format_id = 1) สำหรับตอนนี้
        if ((int) $tournament['ref_format_id'] !== 1) {
            return redirect()->back()->with('error', 'ปัจจุบันระบบรองรับเฉพาะการสร้างสายแบบ Single Elimination เท่านั้น (รูปแบบของการแข่งขันนี้ไม่ใช่ Single Elimination)');
        }

        $registrations = (new RegistrationModel())
            ->where('tournament_id', $tournamentId)
            ->where('status', 'approved')
            ->findAll();

        $solo = $tournament['competition_type'] === 'solo';
        $entrants = [];
        foreach ($registrations as $reg) {
            $entrant = $solo ? $this->soloPlayerId($reg) : $reg['team_id'];
            if (! $entrant) {
                return redirect()->back()->with('error', 'ใบสมัครหมายเลข ' . (int) $reg['registrations_id'] . ' ไม่ได้ระบุผู้เล่น กรุณาปฏิเสธใบสมัครแล้วให้สมัครใหม่');
            }
            $entrants[] = (int) $entrant;
        }
        $entrants = array_values(array_unique($entrants));

        if (count($entrants) < 2) {
            return redirect()->back()->with('error', 'ต้องมีทีมหรือผู้เล่นที่อนุมัติแล้วอย่างน้อย 2 ทีมขึ้นไปจึงจะสามารถสร้างสายการแข่งขันได้');
        }

        shuffle($entrants);
        [$fieldA, $fieldB, $fieldWinner] = $this->sideFields($tournament);

        $size = 1;
        while ($size < count($entrants)) {
            $size *= 2;
        }

        // สร้างโครงทุกรอบ: รอบแรกมี size/2 คู่ รอบต่อไปลดลงครึ่งหนึ่งจนถึงรอบชิง
        $rounds = [];
        for ($matches = intdiv($size, 2), $r = 0; $matches >= 1; $matches = intdiv($matches, 2), $r++) {
            $roundName = $matches === 1 ? 'Final' : ($matches === 2 ? 'Semi-Final' : 'รอบ ' . ($matches * 2));
            for ($i = 0; $i < $matches; $i++) {
                $rounds[$r][$i] = [
                    'tournament_id' => $tournamentId,
                    'round_name' => $roundName,
                    'status' => 'scheduled',
                    'position' => $i,
                ];
            }
        }

        // กระจาย bye ให้คู่ละไม่เกิน 1 และกระจายทั้งสองฝั่งของสาย จึงไม่มีคู่ว่างเจอว่าง
        $byeMatches = array_slice($this->spreadOrder(intdiv($size, 2)), 0, $size - count($entrants));
        $queue = $entrants;
        foreach ($rounds[0] as $i => &$match) {
            $match[$fieldA] = array_shift($queue);

            if (in_array($i, $byeMatches, true)) {
                $match[$fieldWinner] = $match[$fieldA];
                $match['status'] = 'finished';
                $rounds[1][intdiv($i, 2)][$i % 2 === 0 ? $fieldA : $fieldB] = $match[$fieldA];
            } else {
                $match[$fieldB] = array_shift($queue);
            }
        }
        unset($match);

        $db = \Config\Database::connect();
        $db->transBegin();

        $this->model->where('tournament_id', $tournamentId)->delete();

        $matchNo = 1;
        $ids = [];
        foreach ($rounds as $r => $round) {
            foreach ($round as $i => $match) {
                $match['match_no'] = $matchNo++;
                $ids[$r][$i] = $this->model->insert($match);
            }
        }

        for ($r = 0; $r < count($ids) - 1; $r++) {
            foreach ($ids[$r] as $i => $id) {
                $this->model->update($id, ['next_match_id' => $ids[$r + 1][intdiv($i, 2)]]);
            }
        }

        if (! $db->transStatus()) {
            $db->transRollback();

            return redirect()->back()->with('error', 'สร้างสายการแข่งขันไม่สำเร็จ ตารางเดิมยังอยู่');
        }

        $db->transCommit();

        return redirect()->to('adminz/schedules/bracket/' . $tournamentId)->with('success', 'สร้างสายการแข่งขันเรียบร้อยแล้ว');
    }

    public function bracket($tournamentId)
    {
        $tournament = (new TournamentModel())->select('tournaments.*, ref_tournament_names.tmn_name AS name')->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')->find($tournamentId);
        if (! $tournament) {
            return redirect()->to('adminz/schedules')->with('error', 'ไม่พบการแข่งขัน');
        }

        // เฉพาะคู่ที่มาจากตัวสร้างสาย (มี position) คู่ที่เพิ่มเองในตารางไม่นับรวม
        $matches = $this->model
            ->select('match_schedules.*, a.teams_name AS team_a_name, b.teams_name AS team_b_name, pa.username AS player_a_name, pb.username AS player_b_name')
            ->join('teams a', 'a.teams_id = match_schedules.team_a_id', 'left')
            ->join('teams b', 'b.teams_id = match_schedules.team_b_id', 'left')
            ->join('users pa', 'pa.id = match_schedules.player_a_id', 'left')
            ->join('users pb', 'pb.id = match_schedules.player_b_id', 'left')
            ->where('tournament_id', $tournamentId)
            ->where('position IS NOT NULL')
            ->orderBy('match_schedules.id', 'ASC')
            ->findAll();

        [$fieldA, $fieldB, $fieldWinner] = $this->sideFields($tournament);
        $nameKey = $tournament['competition_type'] === 'solo' ? 'player' : 'team';

        foreach ($matches as &$match) {
            $match['side_a_id'] = $match[$fieldA];
            $match['side_b_id'] = $match[$fieldB];
            $match['winner_id'] = $match[$fieldWinner];
            $match['side_a_name'] = $match[$nameKey . '_a_name'];
            $match['side_b_name'] = $match[$nameKey . '_b_name'];
        }
        unset($match);

        $rounds = [];
        $offset = 0;
        for ($size = intdiv(count($matches) + 1, 2); $size >= 1 && $offset < count($matches); $size = intdiv($size, 2)) {
            $rounds[] = array_slice($matches, $offset, $size);
            $offset += $size;
        }

        return view('admin/schedules/bracket', [
            'title' => 'สายการแข่งขัน - ' . $tournament['name'],
            'tournament' => $tournament,
            'rounds' => $rounds,
        ]);
    }

    public function create()
    {
        $data = $this->request->getPost([
            'tournament_id', 'round_name', 'match_no', 'team_a_id', 'team_b_id', 'scheduled_at', 'venue',
        ]);
        // ช่องที่ไม่ได้เลือกต้องเป็น NULL ไม่ใช่ข้อความว่าง
        $data = array_map(static fn ($value) => $value === '' ? null : $value, $data);
        $data['status'] = 'scheduled';

        if (! $this->model->insert($data)) {
            return redirect()->back()->with('error', 'เพิ่มตารางแข่งขันไม่สำเร็จ');
        }

        return redirect()->back()->with('success', 'เพิ่มตารางแข่งขันแล้ว');
    }

    public function update($id)
    {
        $match = $this->model->find($id);
        $tournament = $match ? (new TournamentModel())->find($match['tournament_id']) : null;
        if (! $match || ! $tournament) {
            return redirect()->back()->with('error', 'ไม่พบคู่แข่งขัน');
        }

        $rules = [
            'status'    => 'required|in_list[scheduled,live,finished,cancelled]',
            'score_a'   => 'permit_empty|is_natural',
            'score_b'   => 'permit_empty|is_natural',
            'winner_id' => 'permit_empty|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'ข้อมูลผลการแข่งขันไม่ถูกต้อง');
        }

        [$fieldA, $fieldB, $fieldWinner] = $this->sideFields($tournament);
        $status = (string) $this->request->getPost('status');
        $winner = (int) $this->request->getPost('winner_id') ?: null;

        if (! $match[$fieldA] || ! $match[$fieldB]) {
            return redirect()->back()->with('error', 'คู่นี้ยังมีผู้แข่งไม่ครบ');
        }
        if ($winner !== null && ! in_array($winner, [(int) $match[$fieldA], (int) $match[$fieldB]], true)) {
            return redirect()->back()->with('error', 'ผู้ชนะต้องเป็นหนึ่งในสองฝั่งของคู่นี้');
        }
        if (($status === 'finished') !== ($winner !== null)) {
            return redirect()->back()->with('error', 'เมื่อแข่งจบต้องเลือกผู้ชนะ และเลือกผู้ชนะได้เฉพาะสถานะแข่งจบ');
        }

        $next = $match['next_match_id'] ? $this->model->find($match['next_match_id']) : null;
        if ($next && $next['status'] === 'finished' && (int) $match[$fieldWinner] !== (int) $winner) {
            return redirect()->back()->with('error', 'เปลี่ยนผู้ชนะไม่ได้ เพราะคู่รอบถัดไปแข่งจบแล้ว');
        }

        $score = function (string $field) {
            $value = $this->request->getPost($field);

            return $value === null || $value === '' ? null : (int) $value;
        };

        $this->model->update($id, [
            'score_a' => $score('score_a'),
            'score_b' => $score('score_b'),
            'status' => $status,
            $fieldWinner => $winner,
        ]);

        // ส่งผู้ชนะเข้ารอบถัดไป (position คู่ = ฝั่ง A, คี่ = ฝั่ง B) ถ้ายกเลิกผล ช่องนั้นจะว่าง
        if ($next) {
            $this->model->update($next['id'], [((int) $match['position'] % 2 === 0 ? $fieldA : $fieldB) => $winner]);
        }

        return redirect()->back()->with('success', 'อัปเดตผลการแข่งขันแล้ว');
    }

    private function sideFields(array $tournament): array
    {
        return $tournament['competition_type'] === 'solo'
            ? ['player_a_id', 'player_b_id', 'winner_user_id']
            : ['team_a_id', 'team_b_id', 'winner_team_id'];
    }

    private function soloPlayerId(array $registration): ?int
    {
        if (! empty($registration['user_id'])) {
            return (int) $registration['user_id'];
        }

        $player = (new RegistrationPlayerModel())
            ->where('registration_id', $registration['registrations_id'])
            ->where('is_substitute', 0)
            ->first();

        return ! empty($player['athlete_id']) ? (int) $player['athlete_id'] : null;
    }

    /**
     * ลำดับคู่ที่กระจายห่างกัน เช่น 4 คู่ได้ 0, 2, 1, 3
     */
    private function spreadOrder(int $count): array
    {
        $order = [0];
        while (count($order) < $count) {
            $order = array_merge(
                array_map(static fn ($i) => $i * 2, $order),
                array_map(static fn ($i) => $i * 2 + 1, $order)
            );
        }

        return $order;
    }

    public function delete($id)
    {
        if (session('role') === 'staff') {
            return redirect()->back()->with('error', 'บัญชี Staff ไม่มีสิทธิ์ลบข้อมูล');
        }

        $this->model->delete($id);
        return redirect()->back()->with('success', 'ลบตารางแข่งขันแล้ว');
    }
}
