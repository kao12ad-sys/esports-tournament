<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use App\Models\TeamModel;
use App\Models\UserModel;

class People extends BaseController
{
    public function index(): string
    {
        $role = $this->request->getGet('role');
        $builder = (new UserModel())
                        ->select('users.*, teams.teams_name AS team_name, 
                COALESCE(ap.display_name, cp.display_name, mp.display_name) as display_name, 
                COALESCE(ap.contact_channel, cp.contact_channel, mp.contact_channel) as contact_channel, 
                COALESCE(ap.birth_date, cp.birth_date, mp.birth_date) as birth_date')
            ->join('teams', 'teams.teams_id = users.team_id', 'left')
            ->join('athlete_profiles ap', 'ap.user_id = users.id', 'left')
            ->join('coach_profiles cp', 'cp.user_id = users.id', 'left')
            ->join('manager_profiles mp', 'mp.user_id = users.id', 'left')
            ->where('users.role !=', 'admin');

        if ($role === 'athletes') {
            $builder->whereIn('users.role', ['amateur_athlete', 'pro_athlete']);
        } elseif (in_array($role, ['staff', 'team_manager', 'coach', 'amateur_athlete', 'pro_athlete'], true)) {
            $builder->where('users.role', $role);
        }

        $titles = [
            'staff' => 'จัดการข้อมูล Staff',
            'team_manager' => 'จัดการข้อมูลผู้จัดการทีม',
            'coach' => 'จัดการข้อมูลผู้ฝึกสอน',
            'athletes' => 'จัดการข้อมูลนักกีฬา',
            'amateur_athlete' => 'จัดการข้อมูลนักกีฬาทั่วไป',
            'pro_athlete' => 'จัดการข้อมูลนักกีฬาอาชีพ',
        ];

        return view('admin/people/index', [
            'title' => $titles[$role] ?? 'จัดการผู้จัดการทีม ผู้ฝึกสอน และนักกีฬา',
            'items' => $builder->orderBy('users.id', 'DESC')->findAll(),
            'teams' => (new TeamModel())->findAll(),
            'selectedRole' => $role,
        ]);
    }

    public function create()
    {
        $rules = [
            'username' => 'required|min_length[3]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'role'     => 'required'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'ชื่อผู้ใช้ หรืออีเมลนี้ถูกใช้งานแล้ว (หรือข้อมูลไม่ครบถ้วน)');
        }

        $role = (string) $this->request->getPost('role');
        $password = (string) $this->request->getPost('password');

        if (! $this->canAssignRole($role)) {
            return redirect()->back()->withInput()->with('error', 'ไม่มีสิทธิ์กำหนดบทบาทนี้');
        }

        $userModel = new UserModel();
        $userId = $userModel->insert([
            'team_id' => $this->request->getPost('team_id') ?: null,
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
            'status' => 'active',
        ]);

        if ($userId) {
            (new MemberProfileModel())->insert([
                'user_id' => $userId,
                'team_id' => $this->request->getPost('team_id') ?: null,
                'display_name' => $this->request->getPost('display_name') ?: $this->request->getPost('username'),
                'birth_date' => $this->request->getPost('birth_date') ?: null,
                'contact_channel' => $this->request->getPost('contact_channel'),
                'current_role' => $this->roleLabel($role),
                'athlete_level' => $role === 'pro_athlete' ? 'professional' : ($role === 'amateur_athlete' ? 'general' : null),
            ]);
        }

        return redirect()->back()->with('success', 'เพิ่มสมาชิกแล้ว');
    }

    public function update($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (! $user || $user['role'] === 'admin') {
            return redirect()->back()->with('error', 'ไม่พบข้อมูลสมาชิก');
        }

        // ต้องมีสิทธิ์ทั้งกับบทบาทเดิมของบัญชี (กัน Staff รีเซ็ตรหัสผ่าน Staff คนอื่น) และบทบาทใหม่
        if (! $this->canAssignRole($user['role']) || ! $this->canAssignRole((string) $this->request->getPost('role'))) {
            return redirect()->back()->with('error', 'ไม่มีสิทธิ์แก้ไขบัญชีหรือกำหนดบทบาทนี้');
        }

        $profileModel = new MemberProfileModel();

        $rules = [
            'username' => "required|min_length[3]|is_unique[users.username,id,{$id}]",
            'email'    => "required|valid_email|is_unique[users.email,id,{$id}]",
            'role'     => 'required'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'ชื่อผู้ใช้ หรืออีเมลนี้ถูกใช้งานแล้ว (หรือข้อมูลไม่ครบถ้วน)');
        }

        $role = (string) $this->request->getPost('role');
        $teamId = $this->request->getPost('team_id') ?: null;
        $password = trim((string) $this->request->getPost('password'));
        $userData = [
            'team_id' => $teamId,
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'role' => $role,
            'status' => $this->request->getPost('status') ?: 'active',
        ];

        if ($password !== '') {
            $userData['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $userData);

        $profileData = [
            'user_id' => $id,
            'team_id' => $teamId,
            'display_name' => $this->request->getPost('display_name') ?: $this->request->getPost('username'),
            'birth_date' => $this->request->getPost('birth_date') ?: null,
            'contact_channel' => $this->request->getPost('contact_channel'),
            'current_role' => $this->roleLabel($role),
            'athlete_level' => $role === 'pro_athlete' ? 'professional' : ($role === 'amateur_athlete' ? 'general' : null),
        ];

        $profile = $profileModel->where('user_id', $id)->first();
        if ($profile) {
            $profileModel->update($profile['id'], $profileData);
        } else {
            $profileModel->insert($profileData);
        }

        return redirect()->to(site_url('adminz/people?role=' . ($this->request->getPost('selected_role') ?: 'athletes')))
            ->with('success', 'อัปเดตรายละเอียดสมาชิกแล้ว');
    }

    public function delete($id)
    {
        if (session('role') === 'staff') {
            return redirect()->back()->with('error', 'บัญชี Staff ไม่มีสิทธิ์ลบข้อมูล');
        }

        (new UserModel())->delete($id);

        return redirect()->back()->with('success', 'ลบสมาชิกแล้ว');
    }

    /**
     * บทบาท admin กำหนดผ่านหน้านี้ไม่ได้ และบทบาท staff กำหนดได้เฉพาะ admin
     */
    private function canAssignRole(string $role): bool
    {
        $allowed = ['team_manager', 'manager_level_2', 'coach', 'amateur_athlete', 'pro_athlete'];

        if (session('role') === 'admin') {
            $allowed[] = 'staff';
        }

        return in_array($role, $allowed, true);
    }

    private function roleLabel(string $role): string
    {
        return [
            'staff' => 'Staff',
            'team_manager' => 'ผู้จัดการทีม',
            'coach' => 'ผู้ฝึกสอน',
            'amateur_athlete' => 'นักกีฬาทั่วไป',
            'pro_athlete' => 'นักกีฬาอาชีพ',
        ][$role] ?? $role;
    }
}
