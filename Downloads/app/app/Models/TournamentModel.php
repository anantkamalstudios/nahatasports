<?php

namespace App\Models;

use CodeIgniter\Model;

class TournamentModel extends Model
{
    protected $table = 'tournament';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'image',
        'title',
        // 'allowed_members',
        // 'valid_till',
        // 'booked_slots',
        // 'tournament_date',
        // 'price',
        'content'
    ];

    // Optional: Enable timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}