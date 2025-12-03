<?php
namespace App\Models;

use CodeIgniter\Model;

class EventBookingModel extends Model
{
    protected $table = 'eventbookings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'tournament_id', 
        'slot_id', 
        'user_id', 
        'name', 
        'email', 
        'members_count', 
        'qr_code', 
        'booking_type', 
        'razorpay_payment_id', 
        'status', 
        'created_at'
    ];
}
