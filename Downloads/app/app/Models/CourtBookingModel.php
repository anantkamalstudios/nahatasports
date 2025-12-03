<?php

namespace App\Models;

use CodeIgniter\Model;

class CourtBookingModel extends Model
{
    protected $table      = 'court_bookings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'student_id', 'court_name', 'slot_time', 'price', 'booking_date', 'qr_code', 'valid_until'
    ];
    protected $useTimestamps = true;
}
