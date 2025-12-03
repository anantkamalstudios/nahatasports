<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name', 'phone', 'parent_contact', 'email', 'password', 'student_photo', 'dob', 'id_card',
        'blood_group', 'gender', 'role','coach_id', 'status','passcode','reset_otp',
        'otp_expiry', 'created_at', 'updated_at', 'deleted_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
    protected $protectFields = false;
}
