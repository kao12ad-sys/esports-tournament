<?php

/**
 * ป้ายภาษาไทยของค่าที่เก็บในฐานข้อมูล ใช้ร่วมกันทุกหน้าให้เรียกตรงกัน
 */
if (! function_exists('ui_label')) {
    function ui_label(?string $value): string
    {
        static $labels = [
            'draft' => 'ร่าง', 'open' => 'เปิดรับสมัคร', 'closed' => 'ปิดรับสมัคร', 'running' => 'กำลังแข่งขัน',
            'finished' => 'แข่งจบแล้ว', 'scheduled' => 'รอแข่งขัน', 'live' => 'กำลังแข่ง', 'cancelled' => 'ยกเลิก',
            'pending' => 'รอตรวจสอบ', 'approved' => 'อนุมัติแล้ว', 'rejected' => 'ไม่อนุมัติ', 'withdrawn' => 'ถอนตัว',
            'active' => 'ใช้งาน', 'suspended' => 'ระงับ',
            'admin' => 'ผู้ดูแลระบบ', 'staff' => 'เจ้าหน้าที่', 'team_manager' => 'ผู้จัดการทีม',
            'manager_level_2' => 'ผู้จัดการทีม ระดับ 2', 'coach' => 'ผู้ฝึกสอน',
            'amateur_athlete' => 'นักกีฬาทั่วไป', 'pro_athlete' => 'นักกีฬาอาชีพ',
        ];

        return $labels[(string) $value] ?? ($value === null || $value === '' ? '-' : $value);
    }
}

if (! function_exists('ui_datetime')) {
    function ui_datetime(?string $value): string
    {
        return $value ? date('d/m/Y H:i', strtotime($value)) : '-';
    }
}
