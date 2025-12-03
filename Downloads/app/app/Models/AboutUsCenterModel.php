<?php namespace App\Models;

use CodeIgniter\Model;

class AboutUsCenterModel extends Model
{
    protected $table = 'about_us_centers';
    protected $primaryKey = 'id';
    protected $allowedFields = ['center_name','sub_heading','description','image','button_text','button_link'];
}
