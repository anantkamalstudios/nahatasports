<?php

namespace App\Models;

use CodeIgniter\Model;

class CoachModel extends Model
{
    protected $table = 'coaches';         
    protected $primaryKey = 'id';         

protected $allowedFields = [
  'name',
  'user_id',
  'sport_id',
  'sport',
  'price',
  'availability',
  'certification_text',
  'certification_file',
  'awards',
  'ground',
  'image',
  'coachbio',
];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}