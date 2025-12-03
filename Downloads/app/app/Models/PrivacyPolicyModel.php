<?php

namespace App\Models;

use CodeIgniter\Model;

class PrivacyPolicyModel extends Model
{
    protected $table = 'privacy_policies';  
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'content']; 
}