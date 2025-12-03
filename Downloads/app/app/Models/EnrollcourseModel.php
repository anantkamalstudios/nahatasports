<?php

namespace App\Models;

use CodeIgniter\Model;

class EnrollcourseModel extends Model
{
    protected $table = 'enrollcourse';   
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'user_name',
        'coach_id',
        'coach_name',
        'sport_id',
        'sport_name',
        'price',
        'status',
        'created_at'
    ];

    protected $useTimestamps = false;

    protected $returnType = 'array';
}