<?php
namespace App\Models;

use CodeIgniter\Model;

class ScannedPassModel extends Model
{
    protected $table = 'scanned_passes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['qr_code', 'scanned_at'];
    
    // Fetch visitor passes
    public function getVisitorPassList()
    {
        return $this->like('qr_code', 'Visitor Pass')->orderBy('id', 'DESC')->findAll();
    }
}
