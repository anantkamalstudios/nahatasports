<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentFeesModel extends Model
{
    protected $table = 'student_fees';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'student_id',
        'amount',
        'status',
        'coach_id',
        'admin_status',
        'next_due_date',
        'start_date',
        'end_date',
        'paid_date',
        'qr_code',
        'created_at',
        'updated_at'
    ];

    // Optional: automatically handle created_at and updated_at fields
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $dateFormat    = 'datetime'; // or 'date' if you don't want time
}
