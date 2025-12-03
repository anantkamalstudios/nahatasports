<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'body', 'image', 'sent_to', 'response', 'status', 'created_at'];
    protected $useTimestamps = true;
}
