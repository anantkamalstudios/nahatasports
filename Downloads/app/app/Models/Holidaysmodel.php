<?php

namespace App\Models;

use CodeIgniter\Model;

class Holidaysmodel extends Model
{
    protected $table = 'holidays';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'date',        
        'purpose',
        'coverup',
    ];

    // Optional: Enable timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}