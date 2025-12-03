<?php

namespace App\Controllers;
use App\Models\BookingModel;

class CourtResponse extends BaseController
{
    public function CourtResponse()
    {
        $model = new BookingModel();
        $data['bookings'] = $model->findAll(); 

        return view('court/court_response', $data);
    }

//     public function setStatus($id, $status)
// {
//     $model = new BookingModel();

//     if (in_array($status, ['approved', 'disapproved'])) {
//         $model->update($id, ['status' => $status]);
//     }

//     return redirect()->to('/court_response')->with('success', 'Status updated!');
// }

public function setStatus($id, $status){
    $model = new BookingModel();
    $allowedStatuses = ['approved', 'disapproved', 'pending', 'complete'];
    $status = strtolower($status);
    
    if (in_array($status, $allowedStatuses)) {
        
        $booking = $model->find($id);

        if ($booking) {
            $model->update($id, ['status' => $status]);
            return redirect()->to('/court_response')->with('success', "Booking status updated to '{$status}'.");
        } else {
            return redirect()->to('/court_response')->with('error', 'Booking not found.');
        }
    }

    return redirect()->to('/court_response')->with('error', 'Invalid status.');
}


}