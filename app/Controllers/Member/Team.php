<?php

namespace App\Controllers\Member;

use App\Controllers\BaseController;
use App\Models\TeamHistoryModel;
use App\Models\TeamModel;
use App\Models\UserModel;

class Team extends BaseController
{
    public function index()
    {
        $teamId = session('team_id');
        $teamModel = new TeamModel();
        $userModel = new UserModel();

        if ($this->request->getMethod() === 'POST') {
            if (session('role') !== 'team_manager') {
                return redirect()->back()->with('error', 'เฉพาะผู้จัดการทีมเท่านั้นที่แก้ไขข้อมูลทีมได้');
            }

            $rules = [
                'teams_name' => 'required|max_length[150]',
                'teams_tag' => 'permit_empty|max_length[30]',
                'teams_description' => 'permit_empty',
                'contact_channel' => 'permit_empty|max_length[190]',
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('error', implode('<br>', $this->validator->getErrors()));
            }

            $data = $this->request->getPost(['teams_name', 'teams_tag', 'teams_description', 'contact_channel']);
            $data['status'] = 'active';

            if ($teamId) {
                $teamModel->update($teamId, $data);
            } else {
                $teamId = $teamModel->insert($data);
                $userModel->update(session('user_id'), ['team_id' => $teamId]);
                session()->set('team_id', $teamId);

                (new TeamHistoryModel())->insert([
                    'user_id' => session('user_id'),
                    'team_id' => $teamId,
                    'role' => 'ผู้จัดการทีม',
                    'joined_at' => date('Y-m-d'),
                    'note' => 'สร้างทีมโดยผู้จัดการทีม',
                ]);
            }

            return redirect()->back()->with('success', 'บันทึกข้อมูลทีมแล้ว');
        }

        $teamId = session('team_id');

        $searchUser = (string) $this->request->getGet('search_user');
        $searchResults = [];
        
        if (session('role') === 'team_manager' && $teamId && $searchUser !== '') {
            $searchResults = $userModel
                ->where('team_id', null)
                ->whereIn('role', ['amateur_athlete', 'pro_athlete', 'coach'])
                ->where('status', 'active')
                ->groupStart()
                    ->like('username', $searchUser)
                    ->orLike('email', $searchUser)
                ->groupEnd()
                ->findAll(20);
        }

        return view('member/team', [
            'title' => 'ทีมของฉัน',
            'team' => $teamId ? $teamModel->find($teamId) : null,
            'members' => $teamId ? $userModel->where('team_id', $teamId)->where('role !=', 'admin')->findAll() : [],
            'searchQuery' => $searchUser,
            'searchResults' => $searchResults,
            'histories' => $teamId ? (new TeamHistoryModel())
                ->select('team_histories.*, teams.teams_name AS team_name, users.username')
                ->join('teams', 'teams.teams_id = team_histories.team_id')
                ->join('users', 'users.id = team_histories.user_id')
                ->where('team_histories.team_id', $teamId)
                ->orderBy('team_histories.id', 'DESC')
                ->findAll(30) : [],
        ]);
    }

    public function addMember()
    {
        $teamId = session('team_id');
        if (! $teamId || session('role') !== 'team_manager') {
            return redirect()->back()->with('error', 'ไม่มีสิทธิ์ทำรายการนี้');
        }

        $userId = $this->request->getPost('user_id');
        if (! $userId) {
            return redirect()->back()->with('error', 'กรุณาเลือกสมาชิกที่ต้องการเพิ่ม');
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! $user || $user['team_id'] !== null || ! in_array($user['role'], ['amateur_athlete', 'pro_athlete', 'coach'], true)) {
            return redirect()->back()->with('error', 'ไม่สามารถเพิ่มสมาชิกคนนี้ได้ (อาจมีทีมอยู่แล้วหรือเป็นประเภทบัญชีที่ไม่ถูกต้อง)');
        }

        $userModel->update($userId, ['team_id' => $teamId]);

        (new TeamHistoryModel())->insert([
            'user_id' => $userId,
            'team_id' => $teamId,
            'role' => $user['role'],
            'joined_at' => date('Y-m-d'),
            'note' => 'ถูกเพิ่มเข้าทีมโดยผู้จัดการ',
        ]);

        return redirect()->back()->with('success', 'เพิ่ม ' . esc($user['username']) . ' เข้าสู่ทีมเรียบร้อยแล้ว');
    }

    public function removeMember(int $userId)
    {
        $teamId = session('team_id');
        if (! $teamId || session('role') !== 'team_manager') {
            return redirect()->back()->with('error', 'ไม่มีสิทธิ์ทำรายการนี้');
        }

        if ($userId == session('user_id')) {
            return redirect()->back()->with('error', 'ไม่สามารถลบตัวเองออกจากทีมได้');
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! $user || $user['team_id'] != $teamId) {
            return redirect()->back()->with('error', 'ไม่พบสมาชิกที่ต้องการลบในทีมนี้');
        }

        // Update user to have no team
        $userModel->update($userId, ['team_id' => null]);

        // Find the active history record for this team and update left_at
        $historyModel = new TeamHistoryModel();
        $activeHistory = $historyModel
            ->where('user_id', $userId)
            ->where('team_id', $teamId)
            ->where('left_at', null)
            ->orderBy('id', 'DESC')
            ->first();

        if ($activeHistory) {
            $historyModel->update($activeHistory['id'], [
                'left_at' => date('Y-m-d'),
                'note'    => 'ถูกนำออกจากทีมโดยผู้จัดการ'
            ]);
        } else {
            // Fallback just in case they didn't have an open history
            $historyModel->insert([
                'user_id' => $userId,
                'team_id' => $teamId,
                'role'    => $user['role'],
                'joined_at' => date('Y-m-d'),
                'left_at' => date('Y-m-d'),
                'note'    => 'ถูกนำออกจากทีมโดยผู้จัดการ (ไม่มีประวัติการเข้าร่วมก่อนหน้า)',
            ]);
        }

        return redirect()->back()->with('success', 'นำ ' . esc($user['username']) . ' ออกจากทีมเรียบร้อยแล้ว');
    }
}
