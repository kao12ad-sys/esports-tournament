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

    // กฎตรวจข้อมูลรายคอลัมน์ รับเฉพาะคอลัมน์ที่ประกาศไว้ใน $tables
    protected $fieldRules = [
        'tmn_name'           => 'required|max_length[150]',
        'game_name'          => 'required|max_length[120]',
        'active_players'     => 'required|is_natural_no_zero|less_than_equal_to[100]',
        'substitute_players' => 'required|is_natural|less_than_equal_to[100]',
        'name'               => 'required|max_length[50]',
        'is_open'            => 'required|in_list[0,1]',
        'level_name'         => 'required|max_length[100]',
        'formats_name'       => 'required|max_length[100]',
    ];

    public function store($tableName)
    {
        if (!array_key_exists($tableName, $this->tables)) {
            return redirect()->back()->with('error', 'ตารางไม่ถูกต้อง');
        }

        $data = $this->validatedData($tableName);
        if ($data === null) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $db = \Config\Database::connect();
        $db->table($tableName)->insert($data);

        return redirect()->back()->with('success', 'เพิ่มข้อมูลสำเร็จเรียบร้อย');
    }

    public function update($tableName, $id)
    {
        if (!array_key_exists($tableName, $this->tables)) {
            return redirect()->back()->with('error', 'ตารางไม่ถูกต้อง');
        }

        $data = $this->validatedData($tableName);
        if ($data === null) {
            return redirect()->back()->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $pk = $this->pk_map[$tableName] ?? 'id';
        $db = \Config\Database::connect();
        $db->table($tableName)->where($pk, $id)->update($data);

        return redirect()->back()->with('success', 'แก้ไขข้อมูลสำเร็จเรียบร้อย');
    }

    public function delete($tableName, $id)
    {
        if (session('role') !== 'admin') {
            return redirect()->back()->with('error', 'เฉพาะผู้ดูแลระบบเท่านั้นที่ลบข้อมูลได้');
        }

        if (!array_key_exists($tableName, $this->tables)) {
            return redirect()->back()->with('error', 'ตารางไม่ถูกต้อง');
        }

        $pk = $this->pk_map[$tableName] ?? 'id';
        $db = \Config\Database::connect();

        try {
            $deleted = $db->table($tableName)->where($pk, $id)->delete();
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            $deleted = false;
        }

        if (! $deleted) {
            return redirect()->back()->with('error', 'ลบไม่ได้ เพราะข้อมูลนี้ถูกใช้งานอยู่');
        }

        return redirect()->back()->with('success', 'ลบข้อมูลสำเร็จเรียบร้อย');
    }

    private function validatedData(string $tableName): ?array
    {
        $fields = $this->tables[$tableName]['fields'];
        $rules  = [];
        foreach ($fields as $field => $label) {
            $rules[$field] = ['label' => $label, 'rules' => $this->fieldRules[$field]];
        }

        if (! $this->validate($rules)) {
            return null;
        }

        $data = [];
        foreach ($fields as $field => $label) {
            $data[$field] = trim((string) $this->request->getPost($field));
        }

        return $data;
    }
}
