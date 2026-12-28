<?php
namespace App\Models;
use CodeIgniter\Model;

class AthleteProfileModel extends Model
{
    protected $table = 'athlete_profiles';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'user_id', 'team_id', 'display_name', 'bio', 'birth_date', 
        'contact_channel', 'social_facebook', 'social_line', 
        'social_instagram', 'social_x', 'avatar', 'athlete_level', 'status'
    ];
}
