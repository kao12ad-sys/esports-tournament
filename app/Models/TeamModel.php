<?php

namespace App\Models;

use CodeIgniter\Model;

class TeamModel extends Model
{
    protected $table = 'teams';
    protected $primaryKey = 'teams_id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['teams_name', 'teams_tag', 'teams_description', 'contact_channel', 'status', 'ref_level_id'];
    protected $validationRules = [
        'teams_name'   => 'required|max_length[150]',
        'teams_tag'    => 'permit_empty|max_length[30]',
        'status' => 'required|in_list[active,inactive]',
        'ref_level_id'  => 'required|in_list[1,2,3,4]',
    ];
}
