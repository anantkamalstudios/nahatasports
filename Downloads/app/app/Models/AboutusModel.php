<?php

namespace App\Models;

use CodeIgniter\Model;

class AboutusModel extends Model
{
    protected $table = 'aboutus';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'sinhagad_description',
        'sinhagad_image',
        'gangadham_description',
        'gangadham_image',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Optional: Validation rules (optional, but good practice)
    protected $validationRules = [
        'title'                 => 'required|min_length[3]|max_length[255]',
        'sinhagad_description'  => 'required',
        'gangadham_description' => 'required',
    ];

    protected $validationMessages = [
        'title' => [
            'required' => 'The main title is required.',
        ],
        'sinhagad_description' => [
            'required' => 'Sinhagad Road description is required.',
        ],
        'gangadham_description' => [
            'required' => 'Gangadham Chouk description is required.',
        ],
    ];
}