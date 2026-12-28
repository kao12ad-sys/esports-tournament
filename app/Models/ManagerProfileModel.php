<?php
namespace App\Models;
use CodeIgniter\Model;

class ManagerProfileModel extends Model
{
    protected $table = 'manager_profiles';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id', 'team_id', 'display_name', 'bio', 'birth_date', 
        'contact_channel', 'social_facebook', 'social_line', 
        'social_instagram', 'social_x', 'avatar', 'company_name', 'status'
    ];
}
