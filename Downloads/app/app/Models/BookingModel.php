<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'book_curt';

    protected $allowedFields = [
        'transaction_id',
        'selected_date',
        'court_name',
        'slots',
        'amount',
        'booked_by',
        'status',
        'cancelled_at',
        'online_paid',
        'cash_pending',
        'razorpay_payment_id',
        'location_id',
        'refund_id',
        'refund_status',
        'refund_error',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true; 

    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}




// namespace App\Models;

// use CodeIgniter\Model;

// class BookingModel extends Model
// {
//     protected $table = 'book_curt';
//     protected $allowedFields = ['transaction_id', 'selected_date', 'court_name', 'slots', 'amount', 'booked_by', 'status'];
//     protected $useTimestamps = true;  
// }
