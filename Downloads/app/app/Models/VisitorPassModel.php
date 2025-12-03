<?php namespace App\Models;

use CodeIgniter\Model;

class VisitorPassModel extends Model
{
    protected $table      = 'visitor_passes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['visitor_name', 'phone', 'purpose', 'qr_code', 'generated_by', 'created_at'];
}
