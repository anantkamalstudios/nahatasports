<?php
namespace App\Models;
use CodeIgniter\Model;

class GatePassModel extends Model
{
    protected $table      = 'gate_passes';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'student_id','fee_id','qr_code','valid_until','status'
    ];
}

