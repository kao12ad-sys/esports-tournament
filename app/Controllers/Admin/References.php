<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class References extends BaseController
{
    // pk_map maps table name -> primary key column name
    protected $pk_map = [
        'ref_tournament_names' => 'tmn_id',
        'ref_games'            => 'game_id',
        'ref_levels'           => 'level_id',
        'ref_formats'          => 'formats_id',
        'ref_statuses'         => 'id',
    ];

    protected $tables = [
        'ref_tournament_names' => [
            'label' => 'ชื่อการแข่งขัน',
            'fields' => ['tmn_name' => 'ชื่อการแข่งขัน']
        ],
        'ref_games' => [
            'label' => 'ชื่อเกมการแข่งขัน',
            'fields' => [
                'game_name' => 'ชื่อเกม',
                'active_players' => 'จำนวนตัวจริง',
                'substitute_players' => 'จำนวนตัวสำรอง'
            ]
        ],
        'ref_statuses' => [
            'label' => 'สถานะ',
            'fields' => [
                'name' => 'ชื่อสถานะ',
                'is_open' => 'เป็นสถานะเปิดรับสมัครหรือไม่ (1=ใช่, 0=ไม่ใช่)'
            ]
        ],
        'ref_levels' => [
            'label' => 'ระดับการแข่งขัน',
            'fields' => ['level_name' => 'ระดับการแข่งขัน']
        ],
        'ref_formats' => [
            'label' => 'รูปแบบการแข่งขัน',
            'fields' => ['formats_name' => 'รูปแบบการแข่งขัน']
        ]
    ];

    public function index($tableName = 'ref_tournament_names')
    {
        if (!array_key_exists($tableName, $this->tables)) {
            return redirect()->to('adminz/references');
        }

        $db = \Config\Database::connect();
        $items = $db->table($tableName)->get()->getResultArray();

        return view('admin/references/index', [
            'title' => 'ตั้งค่า: ' . $this->tables[$tableName]['label'],
            'currentTable' => $tableName,
            'tables' => $this->tables,
            'items' => $items,
            'pkField' => $this->pk_map[$tableName] ?? 'id',
        ]);
    }

    public function store($tableName)
    {
        if (!array_key_exists($tableName, $this->tables)) {
            return redirect()->back()->with('error', 'ตารางไม่ถูกต้อง');
        }

        $data = $this->request->getPost();
        
        // Remove csrf token from data
        unset($data[csrf_token()]);

        $db = \Config\Database::connect();
        $db->table($tableName)->insert($data);

        return redirect()->back()->with('success', 'เพิ่มข้อมูลสำเร็จเรียบร้อย');
    }

    public function update($tableName, $id)
    {
        if (!array_key_exists($tableName, $this->tables)) {
            return redirect()->back()->with('error', 'ตารางไม่ถูกต้อง');
        }

        $data = $this->request->getPost();
        unset($data[csrf_token()]);

        $pk = $this->pk_map[$tableName] ?? 'id';
        $db = \Config\Database::connect();
        $db->table($tableName)->where($pk, $id)->update($data);

        return redirect()->back()->with('success', 'แก้ไขข้อมูลสำเร็จเรียบร้อย');
    }

    public function delete($tableName, $id)
    {
        if (!array_key_exists($tableName, $this->tables)) {
            return redirect()->back()->with('error', 'ตารางไม่ถูกต้อง');
        }

        $pk = $this->pk_map[$tableName] ?? 'id';
        $db = \Config\Database::connect();
        $db->table($tableName)->where($pk, $id)->delete();

        return redirect()->back()->with('success', 'ลบข้อมูลสำเร็จเรียบร้อย');
    }
}
