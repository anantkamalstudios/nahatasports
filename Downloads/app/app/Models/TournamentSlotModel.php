<?php
namespace App\Models;

use CodeIgniter\Model;

class TournamentSlotModel extends Model
{
    protected $table = 'tournament_slots';
    protected $primaryKey = 'id';
    protected $allowedFields = ['tournament_id', 'slot_name','pass_price','pass_date','pass_type', 'start_time', 'end_time'];
}
