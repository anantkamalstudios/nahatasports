<?php
namespace App\Models;
use CodeIgniter\Model;

class StudentModel extends Model {
    protected $table = 'students';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'student_id','name','dob','blood_group','sport','batch',
        'phone','whatsapp','avatar'
    ];
}
