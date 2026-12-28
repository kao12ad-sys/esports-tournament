<?php

namespace App\Controllers\Member;

use App\Controllers\BaseController;

class Profile extends BaseController
{
    private function getProfileModel($role)
    {
        if (in_array($role, ['amateur_athlete', 'pro_athlete'])) {
            return new \App\Models\AthleteProfileModel();
        } elseif ($role === 'coach') {
            return new \App\Models\CoachProfileModel();
        } else {
            return new \App\Models\ManagerProfileModel();
        }
    }

    public function index()
    {
        $userId = session('user_id');
        $role = session('role');
        $model = $this->getProfileModel($role);
        $profile = $model->where('user_id', $userId)->first();

        if ($this->request->getMethod() === 'POST') {
            $rules = [
                'display_name' => 'permit_empty|max_length[120]',
                'birth_date' => 'permit_empty|valid_date[Y-m-d]',
                'contact_channel' => 'permit_empty|max_length[190]',
                'social_facebook' => 'permit_empty|max_length[191]',
                'social_line' => 'permit_empty|max_length[100]',
                'social_instagram' => 'permit_empty|max_length[100]',
                'social_x' => 'permit_empty|max_length[100]',
            ];

            // ห้ามใช้ permit_empty กับไฟล์: ไฟล์ไม่อยู่ในข้อมูล POST ทำให้กฎตรวจไฟล์ทั้งหมดถูกข้าม
            $avatar    = $this->request->getFile('avatar');
            $hasAvatar = $avatar !== null && $avatar->getError() !== UPLOAD_ERR_NO_FILE;

            if ($hasAvatar) {
                $rules['avatar'] = 'uploaded[avatar]|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png,image/webp]|ext_in[avatar,jpg,jpeg,png,webp]|max_size[avatar,2048]';
            }

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput()->with('error', implode('<br>', $this->validator->getErrors()));
            }

            $data = $this->request->getPost([
                'display_name', 'bio', 'birth_date', 'contact_channel',
                'social_facebook', 'social_line', 'social_instagram', 'social_x'
            ]);
            $data['team_id'] = session('team_id');
            $data['birth_date'] = $data['birth_date'] ?: null;
            $data['display_name'] = $data['display_name'] ?: session('username');

            if ($this->request->getPost('delete_avatar') === '1' && $profile && ! empty($profile['avatar'])) {
                $this->deleteAvatarFile($profile['avatar']);
                $data['avatar'] = null;
            }

            if ($hasAvatar && $avatar->isValid() && ! $avatar->hasMoved()) {
                if ($profile && ! empty($profile['avatar'])) {
                    $this->deleteAvatarFile($profile['avatar']);
                }

                $avatarName = $avatar->getRandomName();
                if (! is_dir(FCPATH . 'uploads/members')) {
                    mkdir(FCPATH . 'uploads/members', 0755, true);
                }
                $avatar->move(FCPATH . 'uploads/members', $avatarName);
                $data['avatar'] = 'uploads/members/' . $avatarName;
            }

            if ($profile) {
                $model->update($profile['id'], $data);
            } else {
                $data['user_id'] = session('user_id');
                $model->insert($data);
            }

            return redirect()->back()->with('success', 'บันทึกข้อมูลส่วนตัวแล้ว');
        }

        return view('member/profile', [
            'title' => 'ข้อมูลส่วนตัว',
            'profile' => $profile,
        ]);
    }

    public function view($userId)
    {
        $userModel = new \App\Models\UserModel();
        $teamModel = new \App\Models\TeamModel();

        $user = $userModel->find($userId);
        if (! $user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('ไม่พบผู้ใช้งานที่ระบุ');
        }

        $model = $this->getProfileModel($user['role']);
        $profile = $model->where('user_id', $userId)->first();
        $team = $user['team_id'] ? $teamModel->find($user['team_id']) : null;

        // ข้อมูลส่วนตัวเห็นได้เฉพาะเจ้าของ ผู้ดูแล และคนในทีมเดียวกัน
        $canSeePrivate = (int) $user['id'] === (int) session('user_id')
            || in_array(session('role'), ['admin', 'staff'], true);
        if (! $canSeePrivate && $user['team_id']) {
            // อ่านทีมปัจจุบันจากฐานข้อมูล เพราะค่าใน session อาจค้างหลังถูกนำออกจากทีม
            $viewer = $userModel->find(session('user_id'));
            $canSeePrivate = $viewer && (int) $viewer['team_id'] === (int) $user['team_id'];
        }

        if ($profile && ! $canSeePrivate) {
            foreach (['birth_date', 'contact_channel', 'social_facebook', 'social_line', 'social_instagram', 'social_x'] as $field) {
                $profile[$field] = null;
            }
        }

        return view('member/profile_view', [
            'title' => 'โปรไฟล์: ' . ($profile['display_name'] ?? $user['username']),
            'user' => $user,
            'profile' => $profile,
            'team' => $team,
            'canSeePrivate' => $canSeePrivate,
        ]);
    }

    private function deleteAvatarFile(string $avatar): void
    {
        $path = realpath(FCPATH . $avatar);
        $uploadRoot = realpath(FCPATH . 'uploads/members');

        if ($path && str_starts_with($path, $uploadRoot) && is_file($path)) {
            unlink($path);
        }
    }
}
