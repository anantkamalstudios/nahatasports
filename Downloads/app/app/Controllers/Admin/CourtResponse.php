<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\BookingModel;

class CourtResponse extends BaseController
{
public function CourtResponse()
{
    $model = new BookingModel();

    // Get bookings with pagination, e.g., 10 per page
    $data['bookings'] = $model->orderBy('id', 'DESC')->paginate(10);
    $data['pager'] = $model->pager;

    return view('admin/court_response', $data);
}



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

    return redirect()->to('admin/court_response')->with('error', 'Invalid status.');
}


}