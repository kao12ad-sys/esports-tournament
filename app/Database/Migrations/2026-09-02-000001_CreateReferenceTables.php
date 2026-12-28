<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReferenceTables extends Migration
{
    public function up()
    {
        // 1. ตารางชื่อการแข่งขัน (Tournament Names)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 150],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('ref_tournament_names', true);

        // 2. ตารางชื่อเกม (Game Names)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'active_players' => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'substitute_players' => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('ref_games', true);

        // 3. ตารางสถานะ (Statuses)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 50],
            'is_open' => ['type' => 'BOOLEAN', 'default' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('ref_statuses', true);

        // 4. ตารางระดับการแข่งขัน (Levels)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('ref_levels', true);

        // 5. ตารางรูปแบบการแข่งขัน (Formats)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('ref_formats', true);

        // --- เพิ่ม Field ให้ตารางข้อมูลการแข่งขัน (tournaments) ---
        $fields = [
            'ref_tournament_name_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'ref_game_id'            => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'ref_level_id'           => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'ref_status_id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'ref_format_id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
        ];
        $this->forge->addColumn('tournaments', $fields);

        // เพิ่ม Foreign Key ให้ tournaments
        $this->db->query('ALTER TABLE `tournaments` ADD FOREIGN KEY (`ref_tournament_name_id`) REFERENCES `ref_tournament_names`(`id`) ON DELETE SET NULL ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `tournaments` ADD FOREIGN KEY (`ref_game_id`) REFERENCES `ref_games`(`id`) ON DELETE SET NULL ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `tournaments` ADD FOREIGN KEY (`ref_level_id`) REFERENCES `ref_levels`(`id`) ON DELETE SET NULL ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `tournaments` ADD FOREIGN KEY (`ref_status_id`) REFERENCES `ref_statuses`(`id`) ON DELETE SET NULL ON UPDATE CASCADE');
        $this->db->query('ALTER TABLE `tournaments` ADD FOREIGN KEY (`ref_format_id`) REFERENCES `ref_formats`(`id`) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        // ลบ Foreign Key ก่อนลบคอลัมน์
        $this->db->query('ALTER TABLE `tournaments` DROP FOREIGN KEY `tournaments_ref_tournament_name_id_foreign`');
        $this->db->query('ALTER TABLE `tournaments` DROP FOREIGN KEY `tournaments_ref_game_id_foreign`');
        $this->db->query('ALTER TABLE `tournaments` DROP FOREIGN KEY `tournaments_ref_level_id_foreign`');
        $this->db->query('ALTER TABLE `tournaments` DROP FOREIGN KEY `tournaments_ref_status_id_foreign`');
        $this->db->query('ALTER TABLE `tournaments` DROP FOREIGN KEY `tournaments_ref_format_id_foreign`');

        $this->forge->dropColumn('tournaments', 'ref_tournament_name_id');
        $this->forge->dropColumn('tournaments', 'ref_game_id');
        $this->forge->dropColumn('tournaments', 'ref_level_id');
        $this->forge->dropColumn('tournaments', 'ref_status_id');
        $this->forge->dropColumn('tournaments', 'ref_format_id');

        $this->forge->dropTable('ref_formats', true);
        $this->forge->dropTable('ref_levels', true);
        $this->forge->dropTable('ref_statuses', true);
        $this->forge->dropTable('ref_games', true);
        $this->forge->dropTable('ref_tournament_names', true);
    }
}
