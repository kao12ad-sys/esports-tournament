<?php

namespace App\Models;

use CodeIgniter\Model;

class TournamentModel extends Model
{
    /**
     * คืนข้อความเมื่ออยู่นอกช่วงรับสมัคร หรือ null เมื่อสมัครได้ (ช่องวันที่ว่าง = ไม่จำกัด)
     * วันเวลาในฟอร์มกรอกเป็นเวลาไทย จึงเทียบกับเวลาไทย
     */
    public static function registrationWindowError(array $tournament): ?string
    {
        $now = (new \DateTime('now', new \DateTimeZone('Asia/Bangkok')))->format('Y-m-d H:i:s');

        if (! empty($tournament['registration_open_at']) && $now < $tournament['registration_open_at']) {
            return 'ยังไม่ถึงวันเปิดรับสมัคร';
        }

        if (! empty($tournament['registration_close_at']) && $now > $tournament['registration_close_at']) {
            return 'หมดเขตรับสมัครแล้ว';
        }

        return null;
    }

    protected $table = 'tournaments';
    protected $primaryKey = 'Tournament_id';
    protected $returnType = 'array';
    protected $useTimestamps = true; // created_at and updated_at still exist
    protected $allowedFields = [
        'competition_type', 'division', 'application_criteria',
        'rules', 'venue', 'registration_open_at', 'registration_close_at',
        'start_at', 'end_at', 'status', 'max_teams',
        'ref_tournament_name_id', 'ref_game_id', 'ref_level_id', 'ref_format_id'
    ];
    
    protected $validationRules = [
        'ref_tournament_name_id' => 'required|integer',
        'ref_game_id'            => 'required|integer',
        'competition_type'       => 'required|in_list[solo,team]',
        'ref_level_id'           => 'required|integer',
        'status'                 => 'required|in_list[draft,open,closed,running,finished]',
        'ref_format_id'          => 'permit_empty|integer',
        'max_teams'              => 'permit_empty|in_list[4,8,16,32,64,128]',
    ];

    public function getTournamentsWithRefs($status = null)
    {
        $builder = $this->select('tournaments.*, 
            ref_tournament_names.tmn_name as name, 
            ref_games.game_name as game_name,
            ref_games.active_players,
            ref_games.substitute_players,
            ref_levels.level_name as level, 
            ref_formats.formats_name as format')
            ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
            ->join('ref_games', 'ref_games.game_id = tournaments.ref_game_id', 'left')
            ->join('ref_levels', 'ref_levels.level_id = tournaments.ref_level_id', 'left')
            ->join('ref_formats', 'ref_formats.formats_id = tournaments.ref_format_id', 'left');

        if ($status) {
            $builder->where('tournaments.status', $status);
        }

        return $builder->findAll();
    }

    public function getTournamentWithRefs($id)
    {
        return $this->select('tournaments.*, 
            ref_tournament_names.tmn_name as name, 
            ref_games.game_name as game_name,
            ref_games.active_players,
            ref_games.substitute_players,
            ref_levels.level_name as level, 
            ref_formats.formats_name as format')
            ->join('ref_tournament_names', 'ref_tournament_names.tmn_id = tournaments.ref_tournament_name_id', 'left')
            ->join('ref_games', 'ref_games.game_id = tournaments.ref_game_id', 'left')
            ->join('ref_levels', 'ref_levels.level_id = tournaments.ref_level_id', 'left')
            ->join('ref_formats', 'ref_formats.formats_id = tournaments.ref_format_id', 'left')
            ->where('tournaments.Tournament_id', $id)
            ->first();
    }
}
