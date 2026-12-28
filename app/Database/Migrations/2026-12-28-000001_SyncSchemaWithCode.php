<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

/**
 * ปรับ schema ให้ตรงกับโค้ด (Models / Controllers) และสคีมาของฐานข้อมูลที่ใช้งานจริง
 *
 * migration ก่อนหน้าหลายตัวสร้างคอลัมน์ id / name แบบเดิม ขณะที่โค้ดใช้ชื่อใหม่ (teams_id, Tournament_id,
 * tmn_name ฯลฯ) migration นี้จึงเปลี่ยนชื่อคอลัมน์และปรับโครงสร้างให้ตรงกัน
 *
 * ทุกขั้นตอนมีการตรวจก่อนว่าต้องทำหรือไม่ จึงรันซ้ำได้ และบนฐานข้อมูลที่ schema ตรงอยู่แล้วจะไม่เปลี่ยนแปลงอะไร
 * ถ้ามีข้อมูลในคอลัมน์เดิมที่จะถูกลบ migration จะหยุดและแจ้งให้ย้ายข้อมูลก่อน
 */
class SyncSchemaWithCode extends Migration
{
    public function up()
    {
        $this->renameReferenceTables();
        $this->syncTeams();
        $this->syncUserRoles();
        $this->syncTournaments();
        $this->syncRegistrations();
        $this->syncRegistrationPlayers();
        $this->syncMatchSchedules();
        $this->createRoleProfileTables();
    }

    /**
     * ไม่รองรับการย้อนกลับ เพราะเป็นการปรับ schema ให้ตรงกับโค้ด
     */
    public function down()
    {
    }

    private function renameReferenceTables(): void
    {
        $renames = [
            'ref_tournament_names' => [['id', 'tmn_id', 'INT(10) UNSIGNED NOT NULL AUTO_INCREMENT'], ['name', 'tmn_name', 'VARCHAR(150) NOT NULL']],
            'ref_games'            => [['id', 'game_id', 'INT(10) UNSIGNED NOT NULL AUTO_INCREMENT'], ['name', 'game_name', 'VARCHAR(120) NOT NULL']],
            'ref_levels'           => [['id', 'level_id', 'INT(10) UNSIGNED NOT NULL AUTO_INCREMENT'], ['name', 'level_name', 'VARCHAR(100) NOT NULL']],
            'ref_formats'          => [['id', 'formats_id', 'INT(10) UNSIGNED NOT NULL AUTO_INCREMENT'], ['name', 'formats_name', 'VARCHAR(100) NOT NULL']],
        ];

        foreach ($renames as $table => $columns) {
            foreach ($columns as [$from, $to, $definition]) {
                if ($this->hasColumn($from, $table)) {
                    $this->db->query("ALTER TABLE `{$table}` CHANGE `{$from}` `{$to}` {$definition}");
                }
            }
        }
    }

    private function syncTeams(): void
    {
        if ($this->hasColumn('name', 'teams')) {
            $this->db->query(
                'ALTER TABLE `teams`
                    CHANGE `id` `teams_id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
                    CHANGE `name` `teams_name` VARCHAR(150) NOT NULL,
                    CHANGE `tag` `teams_tag` VARCHAR(30) NULL,
                    CHANGE `description` `teams_description` TEXT NULL'
            );
        }

        if (! $this->hasColumn('ref_level_id', 'teams')) {
            $this->db->query('ALTER TABLE `teams` ADD `ref_level_id` INT(10) UNSIGNED NULL');
            $this->db->query('ALTER TABLE `teams` ADD CONSTRAINT `teams_ref_level_id_foreign` FOREIGN KEY (`ref_level_id`) REFERENCES `ref_levels` (`level_id`)');
        }
    }

    private function syncUserRoles(): void
    {
        $this->db->query(
            "ALTER TABLE `users` MODIFY `role` ENUM('admin','staff','team_manager','manager_level_2','coach','amateur_athlete','pro_athlete') NOT NULL"
        );
    }

    private function syncTournaments(): void
    {
        if (! $this->hasColumn('id', 'tournaments')) {
            // schema ตรงแล้ว แต่ยังต้องเพิ่ม max_teams ถ้าไม่มี
            $this->addMaxTeamsIfMissing();
            return;
        }

        // คอลัมน์ข้อความเดิมถูกแทนด้วยตาราง ref_* แล้ว ห้ามลบถ้ายังมีข้อมูลค้างอยู่
        $this->assertNoData('tournaments', ['name', 'game_name', 'format'], 'tournaments');

        $this->dropForeignKeysOn('tournaments', 'ref_status_id');
        $this->dropColumnIfExists('tournaments', 'ref_status_id');
        $this->dropColumnIfExists('tournaments', 'name');
        $this->dropColumnIfExists('tournaments', 'game_name');
        $this->dropColumnIfExists('tournaments', 'format');
        $this->dropColumnIfExists('tournaments', 'min_players');
        $this->dropColumnIfExists('tournaments', 'max_players');

        $this->db->query('ALTER TABLE `tournaments` CHANGE `id` `Tournament_id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT');

        if (! $this->hasColumn('ref_level_id', 'tournaments')) {
            $this->db->query('ALTER TABLE `tournaments` ADD `ref_level_id` INT(10) UNSIGNED NULL');
        }

        $this->addMaxTeamsIfMissing();
    }

    private function addMaxTeamsIfMissing(): void
    {
        if (! $this->hasColumn('max_teams', 'tournaments')) {
            $this->db->query("ALTER TABLE `tournaments` ADD `max_teams` ENUM('4','8','16','32','64','128') NULL");
        }
    }

    private function syncRegistrations(): void
    {
        if (! $this->hasColumn('id', 'registrations')) {
            return;
        }

        $this->assertNoData('registrations', ['note'], 'registrations');

        $this->dropForeignKeysOn('registrations', 'registered_by');
        $this->dropColumnIfExists('registrations', 'registered_by');
        $this->dropColumnIfExists('registrations', 'note');

        $this->db->query('ALTER TABLE `registrations` CHANGE `id` `registrations_id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT');
        // ต้องถอด FK ของ team_id ก่อน เพราะ FK เดิมเป็น ON UPDATE SET NULL และทำให้เปลี่ยนเป็น NOT NULL ไม่ได้
        $this->dropForeignKeysOn('registrations', 'team_id');
        $this->db->query('ALTER TABLE `registrations` MODIFY `team_id` INT(10) UNSIGNED NOT NULL');
        $this->db->query('ALTER TABLE `registrations` ADD CONSTRAINT `registrations_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`teams_id`)');
    }

    private function syncRegistrationPlayers(): void
    {
        if (! $this->hasColumn('user_id', 'registration_players') || $this->hasColumn('athlete_id', 'registration_players')) {
            return;
        }

        $this->dropForeignKeysOn('registration_players', 'registration_id');
        $this->dropForeignKeysOn('registration_players', 'user_id');

        if ($this->indexExists('registration_players', 'registration_id_user_id')) {
            $this->db->query('ALTER TABLE `registration_players` DROP INDEX `registration_id_user_id`');
        }

        $this->db->query('ALTER TABLE `registration_players` CHANGE `id` `rgp_id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT');
        $this->db->query(
            'ALTER TABLE `registration_players`
                ADD `athlete_id` INT(10) UNSIGNED NULL,
                ADD `manager_id` INT(10) UNSIGNED NULL,
                ADD `coach_id` INT(10) UNSIGNED NULL,
                ADD `is_substitute` TINYINT(1) NOT NULL DEFAULT 0'
        );
        $this->db->query('UPDATE `registration_players` SET `athlete_id` = `user_id`');
        $this->db->query('ALTER TABLE `registration_players` DROP `user_id`');

        $this->db->query(
            'ALTER TABLE `registration_players`
                ADD CONSTRAINT `registration_players_registration_id_foreign` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`registrations_id`),
                ADD CONSTRAINT `registration_players_athlete_id_foreign` FOREIGN KEY (`athlete_id`) REFERENCES `users` (`id`),
                ADD CONSTRAINT `registration_players_manager_id_foreign` FOREIGN KEY (`manager_id`) REFERENCES `users` (`id`),
                ADD CONSTRAINT `registration_players_coach_id_foreign` FOREIGN KEY (`coach_id`) REFERENCES `users` (`id`)'
        );
    }

    private function syncMatchSchedules(): void
    {
        if (! $this->hasColumn('next_match_id', 'match_schedules')) {
            $this->db->query('ALTER TABLE `match_schedules` ADD `next_match_id` INT(11) NULL');
        }

        if (! $this->hasColumn('position', 'match_schedules')) {
            $this->db->query('ALTER TABLE `match_schedules` ADD `position` INT(11) NULL');
        }
    }

    private function createRoleProfileTables(): void
    {
        // โค้ด Auth / Member\Profile ใช้ตารางโปรไฟล์แยกตามบทบาท
        $tables = [
            'athlete_profiles' => "
                `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
                `user_id` INT(10) UNSIGNED NOT NULL,
                `team_id` INT(10) UNSIGNED NULL,
                `display_name` VARCHAR(150) NULL,
                `bio` TEXT NULL,
                `birth_date` DATE NULL,
                `contact_channel` VARCHAR(190) NULL,
                `social_facebook` VARCHAR(190) NULL,
                `social_line` VARCHAR(190) NULL,
                `social_instagram` VARCHAR(190) NULL,
                `social_x` VARCHAR(190) NULL,
                `avatar` VARCHAR(255) NULL,
                `athlete_level` ENUM('Rookie','Amateur','Semi-Pro','Pro-Player') NULL,
                `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL",
            'coach_profiles' => "
                `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
                `user_id` INT(10) UNSIGNED NOT NULL,
                `team_id` INT(10) UNSIGNED NULL,
                `display_name` VARCHAR(150) NULL,
                `bio` TEXT NULL,
                `birth_date` DATE NULL,
                `contact_channel` VARCHAR(190) NULL,
                `social_facebook` VARCHAR(190) NULL,
                `social_line` VARCHAR(190) NULL,
                `social_instagram` VARCHAR(190) NULL,
                `social_x` VARCHAR(190) NULL,
                `avatar` VARCHAR(255) NULL,
                `coach_license` VARCHAR(190) NULL,
                `experience_years` INT(3) NULL,
                `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL",
            'manager_profiles' => "
                `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
                `user_id` INT(10) UNSIGNED NOT NULL,
                `team_id` INT(10) UNSIGNED NULL,
                `display_name` VARCHAR(150) NULL,
                `bio` TEXT NULL,
                `birth_date` DATE NULL,
                `contact_channel` VARCHAR(190) NULL,
                `social_facebook` VARCHAR(190) NULL,
                `social_line` VARCHAR(190) NULL,
                `social_instagram` VARCHAR(190) NULL,
                `social_x` VARCHAR(190) NULL,
                `avatar` VARCHAR(255) NULL,
                `company_name` VARCHAR(190) NULL,
                `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL",
        ];

        foreach ($tables as $name => $columns) {
            if ($this->hasTable($name)) {
                continue;
            }

            $this->db->query(
                "CREATE TABLE `{$name}` ({$columns},
                    PRIMARY KEY (`id`),
                    KEY `user_id` (`user_id`),
                    KEY `team_id` (`team_id`),
                    CONSTRAINT `{$name}_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
                    CONSTRAINT `{$name}_ibfk_2` FOREIGN KEY (`team_id`) REFERENCES `teams` (`teams_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            );
        }
    }

    /**
     * ใช้ information_schema โดยตรง เพราะ fieldExists ของ CI4 เก็บ cache ของตารางไว้ในการเชื่อมต่อเดียวกัน
     * ทำให้เห็นคอลัมน์ที่ migration ก่อนหน้าเพิ่งสร้างเป็นว่าไม่มี
     */
    private function hasColumn(string $column, string $table): bool
    {
        $rows = $this->db->query(
            'SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
            [$table, $column]
        )->getResultArray();

        return $rows !== [];
    }

    private function hasTable(string $table): bool
    {
        $rows = $this->db->query(
            'SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? LIMIT 1',
            [$table]
        )->getResultArray();

        return $rows !== [];
    }

    private function dropColumnIfExists(string $table, string $column): void
    {
        if ($this->hasColumn($column, $table)) {
            $this->db->query("ALTER TABLE `{$table}` DROP `{$column}`");
        }
    }

    private function dropForeignKeysOn(string $table, string $column): void
    {
        $rows = $this->db->query(
            'SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL',
            [$table, $column]
        )->getResultArray();

        foreach ($rows as $row) {
            $this->db->query("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$row['CONSTRAINT_NAME']}`");
        }
    }

    private function indexExists(string $table, string $index): bool
    {
        $rows = $this->db->query(
            'SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [$table, $index]
        )->getResultArray();

        return $rows !== [];
    }

    /**
     * @param list<string> $columns
     */
    private function assertNoData(string $table, array $columns, string $label): void
    {
        foreach ($columns as $column) {
            if (! $this->hasColumn($column, $table)) {
                continue;
            }

            $count = (int) $this->db->table($table)->where("{$column} IS NOT NULL AND {$column} <> ''")->countAllResults();
            if ($count > 0) {
                throw new RuntimeException("ตาราง {$label} ยังมีข้อมูลในคอลัมน์ {$column} ({$count} แถว) กรุณาย้ายข้อมูลไปยังตาราง ref_* ก่อนรัน migration นี้");
            }
        }
    }
}
