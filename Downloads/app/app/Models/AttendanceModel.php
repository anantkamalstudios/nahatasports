<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table = 'attendance';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'coach_id', 'attendance_date','attendance_time', 'status', 'remarks'];
}
