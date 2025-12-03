<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\BookingModel;
use App\Models\SportModel;

class SlotAvailability extends ResourceController
{
    // public function index()
    // {
    //     $bookingModel = new BookingModel();
    //     $sportModel = new SportModel();

    //     $requestedDate = $this->request->getGet('date');
    //     $requestedSport = $this->request->getGet('sport_name');

    //     if (!$requestedDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
    //         return $this->respond([
    //             'status' => false,
    //             'message' => 'Please provide a valid date (YYYY-MM-DD)',
    //             'data' => []
    //         ]);
    //     }

    //     if (!$requestedSport) {
    //         return $this->respond([
    //             'status' => false,
    //             'message' => 'Please provide a sport_name parameter',
    //             'data' => []
    //         ]);
    //     }

    //     $bookings = $bookingModel->where('selected_date', $requestedDate)->findAll();
    //     $sports = $sportModel->where('sport_name', $requestedSport)->findAll();
    //     $validCourts = array_column($sports, 'court_name');

    //     $allSlots = ['6am', '7am', '8am', '9am', '10am', '11am', '4pm', '5pm', '6pm', '7pm', '8pm', '9pm', '10pm', '11pm'];
    //     $bookedSlots = [];

    //     foreach ($bookings as $booking) {
    //         if (in_array($booking['court_name'], $validCourts)) {
    //             $slots = json_decode($booking['slots'], true);
    //             if ($slots && is_array($slots)) {
    //                 $bookedSlots = array_merge($bookedSlots, $slots);
    //             }
    //         }
    //     }

    //     $bookedSlots = array_unique($bookedSlots);
    //     $available = array_values(array_diff($allSlots, $bookedSlots));

    //     return $this->respond([
    //         'status' => true,
    //         'message' => 'Available slots for ' . $requestedSport . ' on ' . $requestedDate,
    //         'data' => [
    //             'sport_name' => $requestedSport,
    //             'date' => $requestedDate,
    //             'available_slots' => $available,
    //             'booked_slots' => array_values($bookedSlots),
    //         ]
    //     ]);
    // }

         public function index()
    {
        $bookingModel = new BookingModel();
        $sportModel = new SportModel();

        $requestedDate = $this->request->getGet('date');
        $requestedSport = $this->request->getGet('sport_name');

        if (!$requestedDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)) {
            return $this->respond([
                'status' => false,
                'message' => 'Please provide a valid date (YYYY-MM-DD)',
                'data' => []
            ]);
        }

        if (!$requestedSport) {
            return $this->respond([
                'status' => false,
                'message' => 'Please provide a sport_name parameter',
                'data' => []
            ]);
        }

        // Fetch bookings for the given date
        $bookings = $bookingModel->where('selected_date', $requestedDate)->findAll();
 
        $sports = $sportModel->where('sport_name', $requestedSport)->findAll();
        $validCourts = array_column($sports, 'court_name');

       
        $allSlots = ['6am', '7am', '8am', '9am', '10am', '11am', '4pm', '5pm', '6pm', '7pm', '8pm', '9pm', '10pm', '11pm'];
        $slotPrice = 300;  

        $bookedSlots = [];

       
        foreach ($bookings as $booking) {
            if (in_array($booking['court_name'], $validCourts)) {
                $slots = json_decode($booking['slots'], true);
                if (is_array($slots)) {
                    $bookedSlots = array_merge($bookedSlots, $slots);
                }
            }
        }

        $bookedSlots = array_unique($bookedSlots);

        
        $available = array_values(array_diff($allSlots, $bookedSlots));

       
        $availableWithPrice = [];
        foreach ($available as $slot) {
            $availableWithPrice[] = [
                'time' => $slot,
                'price' => $slotPrice
            ];
        }

        return $this->respond([
            'status' => true,
            'message' => 'Available slots for ' . $requestedSport . ' on ' . $requestedDate,
            'data' => [
                'sport_name'      => $requestedSport,
                'date'            => $requestedDate,
                'available_slots' => $availableWithPrice,
                'booked_slots'    => array_values($bookedSlots),
            ]
        ]);
    }
}
