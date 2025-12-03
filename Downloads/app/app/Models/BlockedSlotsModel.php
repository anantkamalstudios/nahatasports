<?php namespace App\Models;

use CodeIgniter\Model;

class BlockedSlotsModel extends Model
{
    protected $table = 'blocked_slots';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'date', 'court_name', 'slot_time', 'reason', 'created_by'
    ];
}
