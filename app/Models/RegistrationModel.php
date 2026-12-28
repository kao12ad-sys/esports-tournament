<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistrationModel extends Model
{
    protected $table = 'registrations';
    protected $primaryKey = 'registrations_id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['tournament_id', 'team_id', 'user_id', 'status'];
}
