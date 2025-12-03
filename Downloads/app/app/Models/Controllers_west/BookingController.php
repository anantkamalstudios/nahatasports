<?php

namespace App\Controllers;
use App\Models\BookingModel;

class BookingController extends BaseController
{

public function booking_summary()
{
    $request = service('request');
    $selected_date = $request->getPost('selected_date');
    $selected_court = $request->getPost('selected_court');
    $selected_slots_json = $request->getPost('selected_slots');

    $selected_slots = json_decode($selected_slots_json, true) ?? [];

    $data = [
        'selected_date' => $selected_date,
        'selected_court' => $selected_court,
        'selected_slots' => $selected_slots,
    ];

    return view('booking_summary_view', $data);
}

public function qrcode()
{
    $session = session();

    $booking_data = [
        'selected_date'   => $session->get('selected_date'),
        'selected_court'  => $session->get('selected_court'),
        'selected_slots'  => $session->get('selected_slots'),
        'total_amount'    => $session->get('total_amount'),
    ];

    $name = $session->get('name');

    return view('qrcode_view', [
    'selected_court'  => $booking_data['selected_court'],
    'selected_slots'  => $booking_data['selected_slots'],
    'total_amount'    => $booking_data['total_amount'],
    'booking_data'    => $booking_data,
    'name'            => $name,
]);

}



public function saveBookingSession()
{
    $session = session();
    $request = service('request');

    $input = json_decode($request->getBody(), true);

    $session->set('selected_date', $input['selected_date']);
    $session->set('selected_court', $input['selected_court']);
    $session->set('selected_slots', $input['selected_slots']);
    $session->set('total_amount', $input['total_amount']);

    return $this->response->setJSON(['success' => true]);
}


   
public function book_res()
{
    $request = service('request');

    $transaction_id = $request->getPost('transaction_id');
    $selected_date = $request->getPost('selected_date');
    $selected_court = $request->getPost('selected_court');
    $selected_slots = $request->getPost('selected_slots');  
    $total_amount = $request->getPost('total_amount');

    $session = session();
    $name = $session->get('name');

    $status = 'pending';

    $db = \Config\Database::connect();
    $builder = $db->table('book_curt');

    // Check if a pending booking already exists for this user
    $existing = $builder
        ->where('booked_by', $name)
        ->where('status', $status)
        ->get()
        ->getRow();

    if ($existing) {
        // Booking already exists, no insert, just show existing data or message
        return view('booking_responce_view', [
            'transaction_id' => $existing->transaction_id,
            'selected_date' => $existing->selected_date,
            'selected_court' => $existing->court_name,
            'selected_slots' => json_decode($existing->slots),
            'total_amount'   => $existing->amount,
            'name'           => $existing->booked_by,
            'status'         => $existing->status,
            'message'        => 'You already have a pending booking. Please complete or cancel it before making a new one.'
        ]);
    }

    $builder->insert([
        'transaction_id' => $transaction_id,
        'selected_date' => $selected_date,
        'court_name'     => $selected_court,              
        'slots'          => json_encode($selected_slots), 
        'amount'         => $total_amount,                
        'booked_by'      => $name,  
        'status'         => $status,                      
        'created_at'     => date('Y-m-d H:i:s'),          
    ]);

    return view('booking_responce_view', [
        'transaction_id' => $transaction_id,
        'selected_date' => $selected_date,
        'selected_court' => $selected_court,
        'selected_slots' => $selected_slots,
        'total_amount'   => $total_amount,
        'name'           => $name,
        'status'         => $status,
    ]);
}




    
    public function submit_booking()
    {
        $court          = $this->request->getPost('selected_court');
        $slots          = json_decode($this->request->getPost('selected_slots'), true);
        $selectedDate   = $this->request->getPost('selected_date');
        $userId         = session()->get('user_id');  

        if ($court && $slots && $selectedDate) {
            $model = new BookingModel();

            foreach ($slots as $slotId) {
                $model->insert([
                    'user_id'      => $userId,
                    'booking_date' => $selectedDate,
                    'court_name'   => $court,
                    'time_slot'    => $slotId,  
                    'price'        => 300  
                ]);
            }

            return redirect()->to('booking_summary')->with('success', 'Booking Confirmed!');
        } else {
            return redirect()->back()->with('error', 'Please select court, slot, and date.');
        }
    }


}