<?php

namespace App\Models;

use CodeIgniter\Model;

class TermsModel extends Model
{
    protected $table = 'terms';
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