<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use App\Models\AthleteProfileModel;
use App\Models\CoachProfileModel;
use App\Models\ManagerProfileModel;
use App\Models\TeamModel;
use App\Models\UserModel;

class People extends BaseController
{
    public function index(): string
    {
        $role = $this->request->getGet('role');
        $builder = (new UserModel())
                        ->select('users.*, teams.teams_name AS team_name')
            ->select($this->profileColumn('display_name'), false)
            ->select($this->profileColumn('contact_channel'), false)
            ->select($this->profileColumn('birth_date'), false)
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
        $rules = $this->memberRules() + [
            'username' => 'required|min_length[3]|max_length[80]|is_unique[users.username]',
            'email'    => 'required|valid_email|max_length[190]|is_unique[users.email]',
            'password' => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $role = (string) $this->request->getPost('role');

        if (! $this->canAssignRole($role)) {
            return redirect()->back()->withInput()->with('error', 'ไม่มีสิทธิ์กำหนดบทบาทนี้');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        $userId = (new UserModel())->insert([
            'team_id' => $this->request->getPost('team_id') ?: null,
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => $role,
            'status' => 'active',
        ]);

        // บัญชีและโปรไฟล์ต้องสำเร็จพร้อมกัน ไม่ให้เหลือบัญชีค้างครึ่งทาง
        if (! $userId || ! $this->saveProfile((int) $userId, $role, null) || ! $db->transStatus()) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'ไม่สามารถเพิ่มสมาชิกได้ กรุณาตรวจสอบข้อมูลอีกครั้ง');
        }

        $db->transCommit();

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
        $role = (string) $this->request->getPost('role');

        if (! $this->canAssignRole($user['role']) || ! $this->canAssignRole($role)) {
            return redirect()->back()->with('error', 'ไม่มีสิทธิ์แก้ไขบัญชีหรือกำหนดบทบาทนี้');
        }

        $rules = $this->memberRules() + [
            'username' => "required|min_length[3]|max_length[80]|is_unique[users.username,id,{$user['id']}]",
            'email'    => "required|valid_email|max_length[190]|is_unique[users.email,id,{$user['id']}]",
            'password' => 'permit_empty|min_length[8]',
            'status'   => 'permit_empty|in_list[active,suspended]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $userData = [
            'team_id' => $this->request->getPost('team_id') ?: null,
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'role' => $role,
            'status' => $this->request->getPost('status') ?: 'active',
        ];

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $userData['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        if (! $userModel->update($user['id'], $userData) || ! $this->saveProfile((int) $user['id'], $role, $user['role']) || ! $db->transStatus()) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'ไม่สามารถบันทึกการแก้ไขได้ กรุณาตรวจสอบข้อมูลอีกครั้ง');
        }

        $db->transCommit();

        return redirect()->to(site_url('adminz/people?role=' . urlencode((string) ($this->request->getPost('selected_role') ?: 'athletes'))))
            ->with('success', 'อัปเดตรายละเอียดสมาชิกแล้ว');
    }

    public function delete($id)
    {
        if (session('role') === 'staff') {
            return redirect()->back()->with('error', 'บัญชี Staff ไม่มีสิทธิ์ลบข้อมูล');
        }

        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (! $user || $user['role'] === 'admin') {
            return redirect()->back()->with('error', 'ไม่พบข้อมูลสมาชิก');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        // ตารางโปรไฟล์มี FK ชี้มาที่ users โดยไม่ cascade จึงต้องลบก่อน
        foreach (['athlete_profiles', 'coach_profiles', 'manager_profiles'] as $table) {
            $db->table($table)->where('user_id', $user['id'])->delete();
        }

        $deleted = $db->transStatus() && $db->table('users')->where('id', $user['id'])->delete();

        if (! $deleted || ! $db->transStatus()) {
            $db->transRollback();

            return redirect()->back()->with('error', 'ลบไม่ได้ เพราะสมาชิกคนนี้มีข้อมูลการสมัครแข่งขันอ้างอิงอยู่ ให้เปลี่ยนสถานะเป็น Suspended แทน');
        }

        $db->transCommit();

        return redirect()->back()->with('success', 'ลบสมาชิกแล้ว');
    }

    private function memberRules(): array
    {
        return [
            'role'            => 'required',
            'team_id'         => 'permit_empty|is_not_unique[teams.teams_id]',
            'display_name'    => 'permit_empty|max_length[120]',
            'birth_date'      => 'permit_empty|valid_date[Y-m-d]',
            'contact_channel' => 'permit_empty|max_length[190]',
        ];
    }

    private function profileModelFor(string $role)
    {
        if (in_array($role, ['amateur_athlete', 'pro_athlete'], true)) {
            return new AthleteProfileModel();
        }

        return $role === 'coach' ? new CoachProfileModel() : new ManagerProfileModel();
    }

    private function profileColumn(string $column): string
    {
        return "CASE WHEN users.role IN ('amateur_athlete','pro_athlete') THEN ap.{$column} "
            . "WHEN users.role = 'coach' THEN cp.{$column} ELSE mp.{$column} END AS {$column}";
    }

    private function saveProfile(int $userId, string $role, ?string $previousRole): bool
    {
        $model = $this->profileModelFor($role);
        $profile = $model->where('user_id', $userId)->first();

        $data = [
            'team_id' => $this->request->getPost('team_id') ?: null,
            'display_name' => $this->request->getPost('display_name') ?: $this->request->getPost('username'),
            'birth_date' => $this->request->getPost('birth_date') ?: null,
            'contact_channel' => $this->request->getPost('contact_channel') ?: null,
        ];

        // เมื่อย้ายข้ามบทบาท ให้นำข้อมูลส่วนตัวจากโปรไฟล์เดิมมาด้วย (โปรไฟล์เดิมยังเก็บไว้)
        if ($previousRole !== null && $previousRole !== $role) {
            $previous = $this->profileModelFor($previousRole)->where('user_id', $userId)->first() ?? [];
            foreach (['bio', 'social_facebook', 'social_line', 'social_instagram', 'social_x', 'avatar'] as $field) {
                if (! empty($previous[$field]) && empty($profile[$field])) {
                    $data[$field] = $previous[$field];
                }
            }
        }

        // ตั้งระดับนักกีฬาเมื่อเพิ่มใหม่หรือเปลี่ยนบทบาทเท่านั้น ไม่ทับระดับ Rookie / Semi-Pro ที่มีอยู่
        if ($model instanceof AthleteProfileModel && (empty($profile['athlete_level']) || $previousRole !== $role)) {
            $data['athlete_level'] = $role === 'pro_athlete' ? 'Pro-Player' : 'Amateur';
        }

        if ($profile) {
            return (bool) $model->update($profile['id'], $data);
        }

        $data['user_id'] = $userId;
        $data['status'] = 'active';

        return (bool) $model->insert($data);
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
}
