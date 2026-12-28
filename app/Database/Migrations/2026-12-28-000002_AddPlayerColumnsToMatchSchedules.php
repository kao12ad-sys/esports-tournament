<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * รายการเดี่ยวต้องเก็บ user_id ของผู้เล่น ส่วนคอลัมน์ team_* มี FK ชี้ไปตาราง teams จึงเพิ่มคอลัมน์แยก
 */
class AddPlayerColumnsToMatchSchedules extends Migration
{
    private array $columns = ['player_a_id', 'player_b_id', 'winner_user_id'];

    public function up()
    {
        foreach ($this->columns as $column) {
            $this->db->query("ALTER TABLE `match_schedules`
                ADD `{$column}` INT(10) UNSIGNED NULL,
                ADD CONSTRAINT `match_schedules_{$column}_foreign` FOREIGN KEY (`{$column}`) REFERENCES `users` (`id`)");
        }
    }

    public function down()
    {
        foreach ($this->columns as $column) {
            $this->db->query("ALTER TABLE `match_schedules` DROP FOREIGN KEY `match_schedules_{$column}_foreign`");
            $this->db->query("ALTER TABLE `match_schedules` DROP `{$column}`");
        }
    }
}
