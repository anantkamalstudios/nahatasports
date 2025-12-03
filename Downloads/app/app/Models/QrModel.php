<?php

namespace App\Models;

use CodeIgniter\Model;

class QrModel extends Model
{
    protected $table      = 'qrs';
    protected $primaryKey = 'id';

    protected $allowedFields = ['links', 'details', 'qr_url', 'qr_page_url', 'created_at'];
    protected $useTimestamps = false;
}
