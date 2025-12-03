<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\BookingModel;

class Responce extends ResourceController
{
//     public function index()
// {
//     $bookingModel = new BookingModel();
//     $bookings = $bookingModel->findAll();

//     $allSlots = ['6am', '7am', '8am', '9am', '10am', '11am', '4pm', '5pm', '6pm', '7pm', '8pm', '9pm', '10pm', '11pm'];

//     $bookedByDateCourt = [];

//     $today = date('Y-m-d');
//     $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));

//     foreach ($bookings as $booking) {
//         $date = $booking['selected_date'];
//         if ($date < $today || $date > $sixMonthsLater) {
//             continue;
//         }

//         $court = $booking['court_name'];
//         $slots = json_decode($booking['slots'], true) ?? [];

//         if (!isset($bookedByDateCourt[$date])) {
//             $bookedByDateCourt[$date] = [];
//         }
//         if (!isset($bookedByDateCourt[$date][$court])) {
//             $bookedByDateCourt[$date][$court] = [];
//         }

//         foreach ($slots as $slot) {
//             if (!in_array($slot, $bookedByDateCourt[$date][$court])) {
//                 $bookedByDateCourt[$date][$court][] = $slot;
//             }
//         }
//     }

//     $availableSlots = [];

//     $requestedDate = $this->request->getGet('date');

//     if ($requestedDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
//         if ($requestedDate < $today || $requestedDate > $sixMonthsLater) {
//             return $this->respond([
//                 'status' => false,
//                 'message' => 'Date out of allowed range',
//                 'data' => []
//             ]);
//         }

//         $monthKey = substr($requestedDate, 0, 7);
//         $availableSlots[$monthKey] = [];

//         if (isset($bookedByDateCourt[$requestedDate])) {
//             foreach ($bookedByDateCourt[$requestedDate] as $court => $bookedSlots) {
//                 $available = array_values(array_diff($allSlots, $bookedSlots));

//                 if (!empty($available)) {
//                     $availableSlots[$monthKey][$requestedDate][$court] = $available;
//                 }
//             }
//         } else {
           
//             $availableSlots[$monthKey][$requestedDate] = [];  
//         }
//     } else {
         
//         return $this->respond([
//             'status' => false,
//             'message' => 'Please provide a valid date parameter (YYYY-MM-DD)',
//             'data' => []
//         ]);
//     }

//     return $this->respond([
//         'status' => true,
//         'message' => 'Available slots for requested date',
//         'data' => $availableSlots
//     ]);
// }

public function index()
{
    $bookingModel = new BookingModel();
    $bookings = $bookingModel->findAll();

    $allSlots = ['6am', '7am', '8am', '9am', '10am', '11am', '4pm', '5pm', '6pm', '7pm', '8pm', '9pm', '10pm', '11pm'];

    $today = date('Y-m-d');
    $sixMonthsLater = date('Y-m-d', strtotime('+6 months'));

    $requestedDate = $this->request->getGet('date');

    if (!$requestedDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
        return $this->respond([
            'status' => false,
            'message' => 'Please provide a valid date parameter (YYYY-MM-DD)',
            'data' => []
        ]);
    }

    if ($requestedDate < $today || $requestedDate > $sixMonthsLater) {
        return $this->respond([
            'status' => false,
            'message' => 'Date out of allowed range',
            'data' => []
        ]);
    }

    
    $isDateBooked = false;
    foreach ($bookings as $booking) {
        if ($booking['selected_date'] === $requestedDate) {
            $isDateBooked = true;
            break;
        }
    }

    $monthKey = substr($requestedDate, 0, 7);
    $availableSlots = [];
    $availableSlots[$monthKey] = [];
    $availableSlots[$monthKey][$requestedDate] = [];

    if ($isDateBooked) {
       
        $availableSlots[$monthKey][$requestedDate]['any'] = [];  
    } else {
       
        $availableSlots[$monthKey][$requestedDate]['any'] = $allSlots;
    }

    return $this->respond([
        'status' => true,
        'message' => 'Slots availability for ' . $requestedDate,
        'data' => $availableSlots
    ]);
}



}
