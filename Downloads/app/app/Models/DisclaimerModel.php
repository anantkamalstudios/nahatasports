<?php

namespace App\Models;

use CodeIgniter\Model;

class DisclaimerModel extends Model
{
    protected $table = 'disclaimers';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'description'
    ];

    // Optional: Enable timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}