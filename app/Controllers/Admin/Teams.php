<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TeamModel;

class Teams extends BaseController
{
    private TeamModel $model;

    public function __construct()
    {
        $this->model = new TeamModel();
    }

    public function index(): string
    {
        return view('admin/teams/index', [
            'title' => 'จัดการข้อมูลทีม',
            'items' => $this->model->orderBy('teams_id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        $this->model->insert($this->request->getPost(['teams_name', 'teams_tag', 'teams_description', 'contact_channel', 'status', 'ref_level_id']));

        return redirect()->back()->with('success', 'บันทึกทีมแล้ว');
    }

    public function update($id)
    {
        if (! $this->model->find($id)) {
            return redirect()->back()->with('error', 'ไม่พบข้อมูลทีม');
        }

        $this->model->update($id, [
            'teams_name' => $this->request->getPost('teams_name'),
            'teams_tag' => $this->request->getPost('teams_tag'),
            'teams_description' => $this->request->getPost('teams_description'),
            'contact_channel' => $this->request->getPost('contact_channel'),
            'status' => $this->request->getPost('status') ?: 'active',
            'ref_level_id' => $this->request->getPost('ref_level_id') ?: 1,
        ]);

        return redirect()->back()->with('success', 'อัปเดตรายละเอียดทีมแล้ว');
    }

    public function delete($id)
    {
        if (session('role') === 'staff') {
            return redirect()->back()->with('error', 'บัญชี Staff ไม่มีสิทธิ์ลบข้อมูล');
        }

        $this->model->delete($id);

        return redirect()->back()->with('success', 'ลบทีมแล้ว');
    }
}
