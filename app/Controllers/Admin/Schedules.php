<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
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
            ->select('match_schedules.*, ref_tournament_names.tmn_name AS tournament_name, a.teams_name AS team_a, b.teams_name AS team_b')
            ->join('tournaments', 'tournaments.Tournament_id = match_schedules.tournament_id')
            ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
            ->join('teams a', 'a.teams_id = match_schedules.team_a_id', 'left')
            ->join('teams b', 'b.teams_id = match_schedules.team_b_id', 'left')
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
        $tournamentId = $this->request->getPost('tournament_id');
        if (!$tournamentId) {
            return redirect()->back()->with('error', 'กรุณาเลือกการแข่งขัน');
        }

        $tournament = (new TournamentModel())->find($tournamentId);
        if (!$tournament) {
            return redirect()->back()->with('error', 'ไม่พบข้อมูลการแข่งขัน');
        }

        // เฉพาะ Single Elimination (ref_format_id = 1) สำหรับตอนนี้
        if ($tournament['ref_format_id'] != 1 && $tournament['format'] !== 'single_elimination') {
            return redirect()->back()->with('error', 'ปัจจุบันระบบรองรับเฉพาะการสร้างสายแบบ Single Elimination เท่านั้น (รูปแบบของการแข่งขันนี้ไม่ใช่ Single Elimination)');
        }

        $registrations = (new \App\Models\RegistrationModel())
            ->where('tournament_id', $tournamentId)
            ->where('status', 'approved')
            ->findAll();

        if (count($registrations) < 2) {
            return redirect()->back()->with('error', 'ต้องมีทีมหรือผู้เล่นที่อนุมัติแล้วอย่างน้อย 2 ทีมขึ้นไปจึงจะสามารถสร้างสายการแข่งขันได้');
        }

        // ล้างตารางเดิม
        $this->model->where('tournament_id', $tournamentId)->delete();

        // สุ่มรายชื่อทีม
        shuffle($registrations);
        $teams = [];
        foreach ($registrations as $reg) {
            // ถ้าเป็นประเภททีม ใช้ team_id, ถ้าเดี่ยวใช้ user_id
            $teams[] = $tournament['competition_type'] === 'team' ? $reg['team_id'] : $reg['user_id'];
        }

        $numTeams = count($teams);
        
        // หาจำนวนทีมที่ต้องการเพื่อทำให้สายสมบูรณ์ (Power of 2) e.g., 2, 4, 8, 16
        $powerOfTwo = 1;
        while ($powerOfTwo < $numTeams) {
            $powerOfTwo *= 2;
        }

        $byes = $powerOfTwo - $numTeams;
        
        // สร้าง Dummy Teams สำหรับ Byes (null)
        // เพื่อความง่าย เราสร้าง array ให้ครบ Power of 2
        $bracketTeams = $teams;
        for ($i = 0; $i < $byes; $i++) {
            $bracketTeams[] = null;
        }

        // จับคู่รอบแรกสุด
        $rounds = [];
        $currentRound = [];
        
        // Create initial matches (Round 1)
        for ($i = 0; $i < $powerOfTwo; $i += 2) {
            $match = [
                'tournament_id' => $tournamentId,
                'round_name' => 'รอบ ' . $powerOfTwo,
                'team_a_id' => $bracketTeams[$i],
                'team_b_id' => $bracketTeams[$i+1],
                'status' => 'pending',
                'position' => $i / 2,
            ];
            
            // ถ้าแข่งกับ Bye (null) ให้ผ่านเข้ารอบอัตโนมัติ
            if ($bracketTeams[$i] === null) {
                $match['winner_team_id'] = $bracketTeams[$i+1];
                $match['status'] = 'finished';
            } elseif ($bracketTeams[$i+1] === null) {
                $match['winner_team_id'] = $bracketTeams[$i];
                $match['status'] = 'finished';
            }
            
            $currentRound[] = $match;
        }
        $rounds[] = $currentRound;

        // สร้าง Match ล่วงหน้าสำหรับรอบถัดๆ ไปจนถึงรอบชิง (Final)
        $nextRoundMatches = $powerOfTwo / 2;
        while ($nextRoundMatches > 1) {
            $nextRoundMatches /= 2;
            $roundName = ($nextRoundMatches == 1) ? 'Final' : (($nextRoundMatches == 2) ? 'Semi-Final' : 'รอบ ' . ($nextRoundMatches * 2));
            
            $nextRound = [];
            for ($i = 0; $i < $nextRoundMatches; $i++) {
                $nextRound[] = [
                    'tournament_id' => $tournamentId,
                    'round_name' => $roundName,
                    'team_a_id' => null,
                    'team_b_id' => null,
                    'status' => 'pending',
                    'position' => $i,
                ];
            }
            $rounds[] = $nextRound;
        }

        // Insert ลงฐานข้อมูลและทำการ Link next_match_id จากหลังมาหน้า
        // แทรกทีละรอบ แต่เพราะต้องใช้ next_match_id ของรอบหน้ามาใส่ในแมตช์ปัจจุบัน
        // จึงใช้วิธี Insert ทั้งหมดก่อน แล้วค่อยกลับมาผูก
        $insertedRounds = [];
        $matchNo = 1;
        foreach ($rounds as $rIdx => $round) {
            $insertedMatches = [];
            foreach ($round as $mIdx => $match) {
                $match['match_no'] = $matchNo++;
                $id = $this->model->insert($match);
                $match['id'] = $id;
                $insertedMatches[] = $match;
            }
            $insertedRounds[] = $insertedMatches;
        }

        // ผูก next_match_id
        // รอบที่ 0 คือรอบแรกสุด
        for ($r = 0; $r < count($insertedRounds) - 1; $r++) {
            $currentRound = $insertedRounds[$r];
            $nextRound = $insertedRounds[$r + 1];
            
            foreach ($currentRound as $idx => $match) {
                // ผู้ชนะจะไปอยู่ที่ match ไหนในรอบถัดไป?
                // match index 0, 1 -> next match index 0
                // match index 2, 3 -> next match index 1
                $nextMatchIdx = floor($idx / 2);
                $nextMatchId = $nextRound[$nextMatchIdx]['id'];
                
                $this->model->update($match['id'], ['next_match_id' => $nextMatchId]);
                
                // ถ้ารอบปัจจุบันคือ Bye (ชนะอัตโนมัติ) ให้ยิงไปรอบถัดไปเลย
                if ($match['status'] === 'finished' && $match['winner_team_id']) {
                    $isTeamA = ($idx % 2 === 0);
                    $updateField = $isTeamA ? 'team_a_id' : 'team_b_id';
                    $this->model->update($nextMatchId, [$updateField => $match['winner_team_id']]);
                }
            }
        }

        return redirect()->to('adminz/schedules/bracket/' . $tournamentId)->with('success', 'สร้างสายการแข่งขันเรียบร้อยแล้ว');
    }

    public function bracket($tournamentId)
    {
        $tournament = (new TournamentModel())->select('tournaments.*, ref_tournament_names.tmn_name AS name')->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')->find($tournamentId);
        if (!$tournament) {
            return redirect()->to('adminz/schedules')->with('error', 'ไม่พบการแข่งขัน');
        }

        $matches = $this->model
            ->select('match_schedules.*, a.teams_name AS team_a_name, b.teams_name AS team_b_name, u_a.username AS user_a_name, u_b.username AS user_b_name')
            ->join('teams a', 'a.teams_id = match_schedules.team_a_id', 'left')
            ->join('teams b', 'b.teams_id = match_schedules.team_b_id', 'left')
            ->join('users u_a', 'u_a.id = match_schedules.team_a_id', 'left')
            ->join('users u_b', 'u_b.id = match_schedules.team_b_id', 'left')
            ->where('tournament_id', $tournamentId)
            ->orderBy('id', 'ASC')
            ->findAll();

        // จัดกลุ่มตามรอบ (ใช้สูตรคำนวณจำนวนแมตช์ในแต่ละรอบ หรือกรุ๊ปตามลำดับ)
        $rounds = [];
        if (count($matches) > 0) {
            // นับว่ารอบแรกมีกี่แมตช์ 
            // แมตช์ทั้งหมด = PowerOfTwo - 1
            $totalMatches = count($matches);
            $numRounds = log($totalMatches + 1, 2);
            
            $offset = 0;
            $matchesInRound = ($totalMatches + 1) / 2;
            
            for ($r = 0; $r < $numRounds; $r++) {
                $roundMatches = array_slice($matches, $offset, $matchesInRound);
                $rounds[] = $roundMatches;
                $offset += $matchesInRound;
                $matchesInRound /= 2;
            }
        }

        return view('admin/schedules/bracket', [
            'title' => 'สายการแข่งขัน - ' . $tournament['name'],
            'tournament' => $tournament,
            'rounds' => $rounds,
        ]);
    }

    public function create()
    {
        $this->model->insert($this->request->getPost([
            'tournament_id', 'round_name', 'match_no', 'team_a_id', 'team_b_id',
            'scheduled_at', 'venue', 'score_a', 'score_b', 'winner_team_id', 'status',
        ]));

        return redirect()->back()->with('success', 'เพิ่มตารางแข่งขันแล้ว');
    }

    public function update($id)
    {
        $data = $this->request->getPost(['score_a', 'score_b', 'winner_team_id', 'status']);
        $this->model->update($id, $data);

        // ดึงข้อมูล match ปัจจุบัน
        $match = $this->model->find($id);

        if ($match && $match['next_match_id'] && $match['status'] === 'finished' && $match['winner_team_id']) {
            // เราต้องรู้ว่า match นี้เป็น "team_a" หรือ "team_b" ใน next_match_id
            // ปกติแล้วเราอาศัย position (0, 1 -> 0), (2, 3 -> 1)
            // ถ้า position เดิมเป็นเลขคู่ -> ไปลงช่อง team_a ของแมตช์ถัดไป
            // ถ้า position เดิมเป็นเลขคี่ -> ไปลงช่อง team_b ของแมตช์ถัดไป
            
            $isTeamA = ($match['position'] % 2 === 0);
            $updateField = $isTeamA ? 'team_a_id' : 'team_b_id';
            
            $this->model->update($match['next_match_id'], [
                $updateField => $match['winner_team_id']
            ]);
        }

        return redirect()->back()->with('success', 'อัปเดตผลการแข่งขันแล้ว');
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
