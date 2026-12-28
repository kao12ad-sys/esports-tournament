<?php

namespace App\Controllers\Member;

use App\Controllers\BaseController;
use App\Models\RegistrationPlayerModel;
use App\Models\RegistrationModel;
use App\Models\TournamentModel;
use App\Models\UserModel;

class Tournament extends BaseController
{
    public function show(int $id): string
    {
        $tournament = (new TournamentModel())->getTournamentWithRefs($id);
        if (! $tournament) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $teamId = session('team_id');
        $userId = session('user_id');

        // Find the registration for this team/user in this tournament
        $regModel = new RegistrationModel();
        $registration = $regModel
            ->where('tournament_id', $id)
            ->groupStart()
                ->where('team_id', $teamId)
                ->orWhere('user_id', $userId)
            ->groupEnd()
            ->first();

        $roster = [];
        if ($registration) {
            $db = \Config\Database::connect();
            $players = $db->table('registration_players')
                ->where('registration_id', $registration['registrations_id'])
                ->get()->getResultArray();

            $userModel = new UserModel();
            foreach ($players as $p) {
                // athlete
                $athlete = $p['athlete_id'] ? $userModel->find($p['athlete_id']) : null;
                // manager
                $manager = $p['manager_id'] ? $userModel->find($p['manager_id']) : null;
                // coach
                $coach = $p['coach_id'] ? $userModel->find($p['coach_id']) : null;

                $roster[] = [
                    'athlete' => $athlete,
                    'manager' => $manager,
                    'coach'   => $coach,
                    'is_substitute' => (int)$p['is_substitute'],
                ];
            }
        }

        return view('member/tournament_show', [
            'title'        => $tournament['name'],
            'tournament'   => $tournament,
            'registration' => $registration,
            'roster'       => $roster,
        ]);
    }

    public function index(): string
    {
        $teamId = session('team_id');

        return view('member/tournaments', [
            'title' => 'สมัครและตรวจสอบการแข่งขัน',
            'tournaments' => (new TournamentModel())->getTournamentsWithRefs(),
            'registrations' => (new RegistrationModel())->where('team_id', $teamId)->orWhere('user_id', session('user_id'))->findAll(),
            'canRegisterTournament' => $this->canRegisterTournament(),
            'teamAthletes' => $teamId ? (new UserModel())
                ->where('team_id', $teamId)
                ->whereIn('role', ['amateur_athlete', 'pro_athlete'])
                ->where('status', 'active')
                ->orderBy('username', 'ASC')
                ->findAll() : [],
            'teamCoaches' => $teamId ? (new UserModel())
                ->where('team_id', $teamId)
                ->where('role', 'coach')
                ->where('status', 'active')
                ->orderBy('username', 'ASC')
                ->findAll() : [],
        ]);
    }

    public function registerForm(int $id)
    {
        if (! $this->canRegisterTournament()) {
            return redirect()->back()->with('error', 'เฉพาะผู้จัดการทีมเท่านั้นที่สามารถสมัครการแข่งขันได้');
        }

        $tournament = (new TournamentModel())->getTournamentWithRefs($id);
        if (! $tournament || ($tournament['ref_status_name'] ?? $tournament['status']) !== 'เปิด' && ($tournament['ref_status_name'] ?? $tournament['status']) !== 'open') {
            return redirect()->back()->with('error', 'รายการนี้ยังไม่เปิด');
        }

        if ($windowError = TournamentModel::registrationWindowError($tournament)) {
            return redirect()->back()->with('error', $windowError);
        }

        if ($tournament['max_teams']) {
            $regCount = (new \App\Models\RegistrationModel())
                ->where('tournament_id', $id)
                ->whereIn('status', ['pending', 'approved'])
                ->countAllResults();
            if ($regCount >= (int)$tournament['max_teams']) {
                return redirect()->back()->with('error', 'การแข่งขันนี้มีผู้สมัครเต็มจำนวนแล้ว');
            }
        }


        $teamId = session('team_id');
        
        if ($teamId) {
            $team = (new \App\Models\TeamModel())->find($teamId);
            if ($team) {
                $teamLevel = (int) ($team['ref_level_id'] ?? 1);
                $tournamentLevel = (int) ($tournament['ref_level_id'] ?? $tournament['level'] ?? 1);
                $role = session('role');

                if ($role === 'team_manager' && $teamLevel !== $tournamentLevel) {
                    $levelsMap = [1 => 'Rookie', 2 => 'Amateur', 3 => 'Semi-Pro', 4 => 'Pro-Player'];
                    $tName = $tournament['level'] ?? '-';
                    $teamName = $levelsMap[$teamLevel] ?? 'Level ' . $teamLevel;
                    return redirect()->back()->with('error', 'ระดับของทีม (' . $teamName . ') ไม่ตรงกับระดับของการแข่งขัน (' . $tName . ')');
                }
            }
        }

        $userModel = new UserModel();

        return view('member/tournament_register', [
            'title' => 'สมัครเข้าร่วมการแข่งขัน',
            'tournament' => $tournament,
            'teamAthletes' => $teamId ? $userModel->where('team_id', $teamId)->whereIn('role', ['amateur_athlete', 'pro_athlete'])->where('status', 'active')->orderBy('username', 'ASC')->findAll() : [],
            'teamCoaches' => $teamId ? $userModel->where('team_id', $teamId)->where('role', 'coach')->where('status', 'active')->orderBy('username', 'ASC')->findAll() : [],
        ]);
    }

    public function register(int $id)
    {
        if (! $this->canRegisterTournament()) {
            return redirect()->back()->with('error', 'เฉพาะผู้จัดการทีมเท่านั้นที่สามารถสมัครการแข่งขันได้');
        }

        $tournament = (new TournamentModel())->getTournamentWithRefs($id);
        if (! $tournament || ($tournament['ref_status_name'] ?? $tournament['status']) !== 'เปิด' && ($tournament['ref_status_name'] ?? $tournament['status']) !== 'open') {
            return redirect()->back()->with('error', 'รายการนี้ยังไม่เปิด');
        }

        if ($windowError = TournamentModel::registrationWindowError($tournament)) {
            return redirect()->back()->with('error', $windowError);
        }

        if ($tournament['max_teams']) {
            $regCount = (new \App\Models\RegistrationModel())
                ->where('tournament_id', $id)
                ->whereIn('status', ['pending', 'approved'])
                ->countAllResults();
            if ($regCount >= (int)$tournament['max_teams']) {
                return redirect()->back()->with('error', 'การแข่งขันนี้มีผู้สมัครเต็มจำนวนแล้ว');
            }
        }


        if (session('team_id')) {
            $team = (new \App\Models\TeamModel())->find(session('team_id'));
            if ($team) {
                $teamLevel = (int) ($team['ref_level_id'] ?? 1);
                $tournamentLevel = (int) ($tournament['ref_level_id'] ?? $tournament['level'] ?? 1);
                $role = session('role');

                if ($role === 'team_manager' && $teamLevel !== $tournamentLevel) {
                    $levelsMap = [1 => 'Rookie', 2 => 'Amateur', 3 => 'Semi-Pro', 4 => 'Pro-Player'];
                    $tName = $tournament['level'] ?? '-';
                    $teamName = $levelsMap[$teamLevel] ?? 'Level ' . $teamLevel;
                    return redirect()->back()->with('error', 'ระดับของทีม (' . $teamName . ') ไม่ตรงกับระดับของการแข่งขัน (' . $tName . ')');
                }

                if ($role === 'manager_level_2' && $tournamentLevel < 2) {
                    return redirect()->back()->with('error', 'สิทธิ์ Manager Level 2 สามารถสมัครการแข่งขันระดับ 2 ขึ้นไปได้เท่านั้น');
                }
            }
        }

        if (! session('team_id')) {
            return redirect()->back()->with('error', 'ต้องมีทีมก่อนสมัครการแข่งขัน');
        }

        $isSolo = $tournament['competition_type'] === 'solo';
        $registrationModel = new RegistrationModel();

        $rawActive = array_filter(array_map('intval', (array) $this->request->getPost('active_ids')));
        $rawSubstitute = array_filter(array_map('intval', (array) $this->request->getPost('substitute_ids')));
        $rawCoach = array_filter(array_map('intval', (array) $this->request->getPost('coach_ids')));

        $allRawIds = array_merge($rawActive, $rawSubstitute, $rawCoach);
        if (count($allRawIds) !== count(array_unique($allRawIds))) {
            return redirect()->back()->with('error', 'ห้ามเลือกผู้เล่นซ้ำซ้อน (ชื่อเดียวกันในหลายช่อง)');
        }

        $activeIds = array_values(array_unique($rawActive));
        $substituteIds = array_values(array_unique($rawSubstitute));
        $coachIds = array_values(array_unique($rawCoach));
        $allIds = array_merge($activeIds, $substituteIds, $coachIds);

        // รายการเดี่ยวใช้ผู้เล่น 1 คนเสมอ ส่วนรายการทีมใช้จำนวนตามเกม (ref_games)
        $minPlayers = $isSolo ? 1 : max(1, (int) ($tournament['active_players'] ?? 1));
        $maxPlayers = $isSolo ? 0 : max(0, (int) ($tournament['substitute_players'] ?? 0));

        if (count($activeIds) !== $minPlayers) {
            return redirect()->back()->with('error', 'จำนวนผู้เล่นตัวจริงต้องมี ' . $minPlayers . ' คน');
        }

        if (count($substituteIds) > $maxPlayers) {
            return redirect()->back()->with('error', 'จำนวนผู้เล่นสำรองห้ามเกิน ' . $maxPlayers . ' คน');
        }

        if (count($coachIds) > 1) {
            return redirect()->back()->with('error', 'เลือกผู้ฝึกสอนได้ไม่เกิน 1 คน');
        }

        $validMembers = (new UserModel())
            ->where('team_id', session('team_id'))
            ->where('status', 'active')
            ->whereIn('id', $allIds ?: [0])
            ->findAll();

        if (count($validMembers) !== count($allIds)) {
            return redirect()->back()->with('error', 'รายชื่อสมาชิกที่เลือกไม่ถูกต้อง หรือไม่ได้อยู่ในทีมของคุณ');
        }

        if ($isSolo) {
            foreach ($validMembers as $member) {
                if ((int) $member['id'] === $activeIds[0] && ! in_array($member['role'], ['amateur_athlete', 'pro_athlete'], true)) {
                    return redirect()->back()->with('error', 'ผู้แข่งรายการเดี่ยวต้องเป็นนักกีฬา');
                }
            }
        }

        // ทีมหนึ่งสมัครได้หนึ่งใบต่อรายการ และผู้เล่นเดี่ยวคนเดียวกันสมัครซ้ำไม่ได้
        $existing = $registrationModel
            ->where('tournament_id', $id)
            ->groupStart()
                ->where('team_id', session('team_id'))
                ->orWhere('user_id', $isSolo ? $activeIds[0] : session('user_id'))
            ->groupEnd()
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'สมัครรายการนี้แล้ว');
        }

        $data = [
            'tournament_id' => $id,
            'team_id' => session('team_id'),
            'status' => 'pending',
        ];

        if ($isSolo) {
            $data['user_id'] = $activeIds[0];
        }

        $registrationId = $registrationModel->insert($data);

        if ($registrationId) {
            $managerId = session('user_id');
            $coachId = !empty($coachIds) ? $coachIds[0] : null;
            
            $rows = [];
            foreach ($activeIds as $uid) {
                $rows[] = [
                    'registration_id' => $registrationId, 
                    'athlete_id' => $uid, 
                    'manager_id' => $managerId,
                    'coach_id' => $coachId,
                    'is_substitute' => 0
                ];
            }
            foreach ($substituteIds as $uid) {
                $rows[] = [
                    'registration_id' => $registrationId, 
                    'athlete_id' => $uid, 
                    'manager_id' => $managerId,
                    'coach_id' => $coachId,
                    'is_substitute' => 1
                ];
            }
            
            if (!empty($rows)) {
                (new RegistrationPlayerModel())->insertBatch($rows);
            }
            
            // Auto close if full
            if (!empty($tournament['max_teams'])) {
                $newCount = (new \App\Models\RegistrationModel())
                    ->where('tournament_id', $id)
                    ->whereIn('status', ['pending', 'approved'])
                    ->countAllResults();
                if ($newCount >= (int)$tournament['max_teams']) {
                    (new \App\Models\TournamentModel())->update($id, ['status' => 'closed']);
                }
            }
        }

        return redirect()->to('/member/tournaments')->with('success', 'ส่งใบสมัครการแข่งขัน ' . esc($tournament['name']) . ' แล้ว รอผู้ดูแลอนุมัติ');
    }

    public function cancel(int $id)
    {
        if (! $this->canRegisterTournament()) {
            return redirect()->back()->with('error', 'เฉพาะผู้จัดการทีมเท่านั้นที่สามารถยกเลิกการสมัครได้');
        }

        $model = new RegistrationModel();

        // Find the registration for this team/user and tournament
        $reg = $model
            ->where('tournament_id', $id)
            ->groupStart()
                ->where('team_id', session('team_id'))
                ->orWhere('user_id', session('user_id'))
            ->groupEnd()
            ->first();

        if (! $reg) {
            return redirect()->back()->with('error', 'ไม่พบข้อมูลการสมัครที่จะยกเลิก');
        }

        if ($reg['status'] === 'approved') {
            return redirect()->back()->with('error', 'ใบสมัครอนุมัติแล้ว ยกเลิกเองไม่ได้ กรุณาติดต่อผู้ดูแลการแข่งขัน');
        }

        $cancelReason = (string) $this->request->getPost('cancel_reason');
        $otherReason  = (string) $this->request->getPost('cancel_reason_other');

        if ($cancelReason === 'other') {
            $reason = trim($otherReason);
        } else {
            $reason = $cancelReason;
        }

        if (empty($reason)) {
            return redirect()->back()->with('error', 'กรุณาระบุเหตุผลในการยกเลิก');
        }

        (new RegistrationPlayerModel())->where('registration_id', $reg['registrations_id'])->delete();
        $model->delete($reg['registrations_id']);

        return redirect()->back()->with('success', 'ยกเลิกการสมัครแข่งขันเรียบร้อย เหตุผล: ' . esc($reason));
    }

    private function canRegisterTournament(): bool
    {
        return in_array(session('role'), ['team_manager', 'manager_level_2'], true);
    }
}
