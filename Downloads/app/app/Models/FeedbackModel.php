<?php namespace App\Models;

use CodeIgniter\Model;

class FeedbackModel extends Model
{
    protected $table = 'feedbacks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['session_id','student_id', 'feedback'];
    public $timestamps = true;  
}