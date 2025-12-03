<?php

namespace App\Models;

use CodeIgniter\Model;

class CancelationPolicyModel extends Model
{
    protected $table = 'cancelation_policies';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'description', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
}