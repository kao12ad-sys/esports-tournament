<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * เปลี่ยนรหัสผ่านของผู้ใช้จากเครื่องเซิร์ฟเวอร์ เช่น php spark user:password admin
 */
class SetUserPassword extends BaseCommand
{
    protected $group       = 'Users';
    protected $name        = 'user:password';
    protected $description = 'ตั้งรหัสผ่านใหม่ให้ผู้ใช้';
    protected $usage       = 'user:password <ชื่อผู้ใช้หรืออีเมล>';

    public function run(array $params)
    {
        $login = $params[0] ?? CLI::prompt('ชื่อผู้ใช้หรืออีเมล');
        $users = new UserModel();
        $user  = $users->groupStart()->where('username', $login)->orWhere('email', $login)->groupEnd()->first();

        if (! $user) {
            CLI::error('ไม่พบผู้ใช้: ' . $login);

            return EXIT_ERROR;
        }

        $password = (string) CLI::prompt('รหัสผ่านใหม่ (อย่างน้อย 8 ตัว)');
        if (strlen($password) < 8) {
            CLI::error('รหัสผ่านต้องยาวอย่างน้อย 8 ตัว');

            return EXIT_ERROR;
        }

        if ((string) CLI::prompt('พิมพ์รหัสผ่านอีกครั้ง') !== $password) {
            CLI::error('รหัสผ่านสองครั้งไม่ตรงกัน ไม่ได้เปลี่ยน');

            return EXIT_ERROR;
        }

        $users->update($user['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        CLI::write('เปลี่ยนรหัสผ่านของ ' . $user['username'] . ' แล้ว', 'green');

        return EXIT_SUCCESS;
    }
}
