<?php

namespace App\Models;

use CodeIgniter\Model;

class BatchModel extends Model
{
    protected $table      = 'batch';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'sport_id',
        'name',
        'month',
        'age_group',
        'duration',
        'days',
        'start_time',
        'end_time',
        'price',
        'coach_id',
        'coach',
        'created_at',
        'updated_at'
    ];

    // If you want automatic timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';


}