<?php

namespace App\Controllers;

use App\Models\BookingModel;

class BookingController extends BaseController
{
    // public function booking_summary()
    // {
    //     $request = service('request');

    //     $selected_date = $request->getPost('selected_date');
    //     $selected_court = $request->getPost('selected_court');
    //     $selected_slots_json = $request->getPost('selected_slots');
    //     $selected_slots = json_decode($selected_slots_json, true) ?? [];

    //     $slot_count = count($selected_slots);
    //     $slot_price = 300;
    //     $total_amount = $slot_count * $slot_price;

    //     session()->set('booking_summary', [
    //         'date' => $selected_date,
    //         'court' => $selected_court,
    //         'slots' => $selected_slots,
    //         'amount' => $total_amount
    //     ]);

    //     return view('user/booking_summary_view', [
    //         'selected_date' => $selected_date,
    //         'selected_court' => $selected_court,
    //         'selected_slots' => $selected_slots,
    //         'total_amount' => $total_amount
    //     ]);
    // }

    // public function booking_summary()
    // {
    //     $session = session();
    //     $request = $this->request;
        
    //     $selected_date = $request->getPost('selected_date');
    //     $selected_courts = json_decode($request->getPost('selected_courts'), true) ?? [];
    //     $selected_slots  = json_decode($request->getPost('selected_slots'), true) ?? [];

    //     $selected_courts = is_array($selected_courts) ? $selected_courts : [$selected_courts];
    //     $selected_slots  = is_array($selected_slots) ? $selected_slots : [$selected_slots];

       
        
    //     $courts = [
    //                 'Badminton Court 1' => [
    //                     'Happy Hours' => [
    //                         'Mon–Fri' => [
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 200],
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 200],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 200],
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200],
    //                             ['time' => '11:00 PM - 12:00 AM', 'price' => 200]
    //                         ],
    //                         'Sat' => [
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 200],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 200],
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 200],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 200],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 200],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 200],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200]
    //                         ],
    //                         'Sun' => [
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 200],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 200],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 200],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 200],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200]
    //                         ]
    //                     ],
    //                     'Prime Hours' => [
    //                         'Mon–Fri' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 300],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 300],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 300],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 300],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 300]
    //                         ],
    //                         'Sat' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 300]
    //                         ],
    //                         'Sun' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 300],
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 300],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 300]
    //                         ]
    //                     ]
    //                 ],
    //                 'Badminton Court 2' => [
    //                     'Happy Hours' => [
    //                         'Mon–Fri' => [
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 200],
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 200],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 200],
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200],
    //                             ['time' => '11:00 PM - 12:00 AM', 'price' => 200]
    //                         ],
    //                         'Sat' => [
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 200],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 200],
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 200],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 200],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 200],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 200],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200]
    //                         ],
    //                         'Sun' => [
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 200],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 200],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 200],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 200],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200]
    //                         ]
    //                     ],
    //                     'Prime Hours' => [
    //                         'Mon–Fri' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 300],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 300],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 300],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 300],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 300]
    //                         ],
    //                         'Sat' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 300]
    //                         ],
    //                         'Sun' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 300],
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 300],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 300]
    //                         ]
    //                     ]
    //                 ],
    //                 'Badminton Court 3' => [
    //                     'Happy Hours' => [
    //                         'Mon–Fri' => [
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 200],
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 200],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 200],
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200],
    //                             ['time' => '11:00 PM - 12:00 AM', 'price' => 200]
    //                         ],
    //                         'Sat' => [
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 200],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 200],
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 200],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 200],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 200],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 200],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200]
    //                         ],
    //                         'Sun' => [
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 200],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 200],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 200],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 200],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200]
    //                         ]
    //                     ],
    //                     'Prime Hours' => [
    //                         'Mon–Fri' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 300],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 300],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 300],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 300],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 300]
    //                         ],
    //                         'Sat' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 300]
    //                         ],
    //                         'Sun' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 300],
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 300],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 300]
    //                         ]
    //                     ]
    //                 ],
    //                 'Badminton Court 4' => [
    //                     'Happy Hours' => [
    //                         'Mon–Fri' => [
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 200],
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 200],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 200],
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200],
    //                             ['time' => '11:00 PM - 12:00 AM', 'price' => 200]
    //                         ],
    //                         'Sat' => [
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 200],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 200],
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 200],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 200],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 200],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 200],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200]
    //                         ],
    //                         'Sun' => [
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 200],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 200],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 200],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 200],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 200],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 200],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 200],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 200],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 200],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 200],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 200]
    //                         ]
    //                     ],
    //                     'Prime Hours' => [
    //                         'Mon–Fri' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 300],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 300],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 300],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 300],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 300]
    //                         ],
    //                         'Sat' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 300]
    //                         ],
    //                         'Sun' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 300],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 300],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 300],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 300],
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 300],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 300]
    //                         ]
    //                     ]
    //                 ],
    //                 'Pickle Ball (Indoor)' => [
    //                     'Happy Hours' => [
    //                         'Mon–Fri' => [
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 400],
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 400],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 400],
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 400],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 400],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 400],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 400],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 400],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 400],
    //                             ['time' => '11:00 PM - 12:00 AM', 'price' => 400]
    //                         ],
    //                         'Sat' => [
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 400],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 400],
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 400],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 400],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 400],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 400],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 400],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 400],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 400],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 400],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 400],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 400],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 400]
    //                         ],
    //                         'Sun' => [
    //                             ['time' => '12:00 PM - 1:00 PM', 'price' => 400],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 400],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 400],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 400],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 400],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 400],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 400],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 400],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 400],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 400],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 400]
    //                         ]
    //                     ],
    //                     'Prime Hours' => [
    //                         'Mon–Fri' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 600],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 600],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 600],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 600],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 600],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 600],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 600],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 600]
    //                         ],
    //                         'Sat' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 600],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 600],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 600],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 600]
    //                         ],
    //                         'Sun' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 600],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 600],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 600],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 600],
    //                             ['time' => '10:00 AM - 11:00 AM', 'price' => 600],
    //                             ['time' => '11:00 AM - 12:00 PM', 'price' => 600]
    //                         ]
    //                     ]
    //                 ],
    //                 'BasketBall Court' => [
    //                     'Monday to Friday' => [
    //                         ['time' => '6:00 AM - 7:00 AM', 'price' => 750],
    //                         ['time' => '8:00 AM - 9:00 AM', 'price' => 1200],
    //                         ['time' => '9:00 AM - 10:00 AM', 'price' => 1200],
    //                         ['time' => '10:00 AM - 11:00 AM', 'price' => 1200],
    //                         ['time' => '11:00 AM - 12:00 PM', 'price' => 1200],
    //                         ['time' => '12:00 PM - 1:00 PM', 'price' => 1200],
    //                         ['time' => '1:00 PM - 2:00 PM', 'price' => 1200],
    //                         ['time' => '2:00 PM - 3:00 PM', 'price' => 1200],
    //                         ['time' => '3:00 PM - 4:00 PM', 'price' => 1200],
    //                         ['time' => '4:00 PM - 5:00 PM', 'price' => 1200],
    //                         ['time' => '10:00 PM - 11:00 PM', 'price' => 1200],
    //                         ['time' => '11:00 PM - 12:00 AM', 'price' => 1200]
    //                     ],
    //                     'Saturday' => [
    //                         ['time' => '6:00 AM - 7:00 AM', 'price' => 750],
    //                         ['time' => '7:00 AM - 8:00 AM', 'price' => 750],
    //                         ['time' => '10:00 AM - 11:00 AM', 'price' => 1200],
    //                         ['time' => '11:00 AM - 12:00 PM', 'price' => 1200],
    //                         ['time' => '12:00 PM - 1:00 PM', 'price' => 1200],
    //                         ['time' => '1:00 PM - 2:00 PM', 'price' => 1200],
    //                         ['time' => '2:00 PM - 3:00 PM', 'price' => 1200],
    //                         ['time' => '3:00 PM - 4:00 PM', 'price' => 1200],
    //                         ['time' => '4:00 PM - 5:00 PM', 'price' => 1200],
    //                         ['time' => '5:00 PM - 6:00 PM', 'price' => 1200],
    //                         ['time' => '7:30 PM - 8:00 PM', 'price' => 1200],
    //                         ['time' => '8:00 PM - 9:00 PM', 'price' => 1200],
    //                         ['time' => '9:00 PM - 10:00 PM', 'price' => 1200],
    //                         ['time' => '10:00 PM - 11:00 PM', 'price' => 1200],
    //                         ['time' => '11:00 PM - 12:00 AM', 'price' => 1200]
    //                     ],
    //                     'Sunday' => [
    //                         ['time' => '6:00 AM - 7:00 AM', 'price' => 750],
    //                         ['time' => '7:00 AM - 8:00 AM', 'price' => 750],
    //                         ['time' => '10:00 AM - 11:00 AM', 'price' => 1200],
    //                         ['time' => '11:00 AM - 12:00 PM', 'price' => 1200],
    //                         ['time' => '12:00 PM - 1:00 PM', 'price' => 1200],
    //                         ['time' => '1:00 PM - 2:00 PM', 'price' => 1200],
    //                         ['time' => '2:00 PM - 3:00 PM', 'price' => 1200],
    //                         ['time' => '3:00 PM - 4:00 PM', 'price' => 1200],
    //                         ['time' => '4:00 PM - 5:00 PM', 'price' => 1200],
    //                         ['time' => '5:00 PM - 6:00 PM', 'price' => 1200],
    //                         ['time' => '7:30 PM - 8:00 PM', 'price' => 1200],
    //                         ['time' => '8:00 PM - 9:00 PM', 'price' => 1200],
    //                         ['time' => '9:00 PM - 10:00 PM', 'price' => 1200],
    //                         ['time' => '10:00 PM - 11:00 PM', 'price' => 1200],
    //                         ['time' => '11:00 PM - 12:00 AM', 'price' => 1200]
    //                     ]
    //                 ],
    //                 'Cricket Nets' => [
    //                     'Without Bowling Machine' => [
    //                         'Monday' => [
    //                             ['time' => 'All Day', 'price' => 500]
    //                         ],
    //                         'Tuesday–Saturday' => [
    //                             ['time' => '8:30 AM - 9:30 AM', 'price' => 500],
    //                             ['time' => '9:30 AM - 10:30 AM', 'price' => 500],
    //                             ['time' => '10:30 AM - 11:30 AM', 'price' => 500],
    //                             ['time' => '11:30 AM - 12:30 PM', 'price' => 500],
    //                             ['time' => '12:30 PM - 1:30 PM', 'price' => 500],
    //                             ['time' => '1:30 PM - 2:30 PM', 'price' => 500],
    //                             ['time' => '2:30 PM - 3:30 PM', 'price' => 500],
    //                             ['time' => '3:30 PM - 4:30 PM', 'price' => 500],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 800],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 800],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 800],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 800],
    //                             ['time' => '11:00 PM - 12:00 AM', 'price' => 800]
    //                         ],
    //                         'Sunday' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 500],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 500],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 500],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 500],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 800],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 800],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 800],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 800],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 800],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 800],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 800],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 800],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 800],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 800],
    //                             ['time' => '11:00 PM - 12:00 AM', 'price' => 800]
    //                         ]
    //                     ],
    //                     'With Bowling Machine' => [
    //                         'Monday' => [
    //                             ['time' => 'All Day', 'price' => 1000]
    //                         ],
    //                         'Tuesday–Saturday' => [
    //                             ['time' => '8:30 AM - 9:30 AM', 'price' => 1000],
    //                             ['time' => '9:30 AM - 10:30 AM', 'price' => 1000],
    //                             ['time' => '10:30 AM - 11:30 AM', 'price' => 1000],
    //                             ['time' => '11:30 AM - 12:30 PM', 'price' => 1000],
    //                             ['time' => '12:30 PM - 1:30 PM', 'price' => 1000],
    //                             ['time' => '1:30 PM - 2:30 PM', 'price' => 1000],
    //                             ['time' => '2:30 PM - 3:30 PM', 'price' => 1000],
    //                             ['time' => '3:30 PM - 4:30 PM', 'price' => 1000],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 1500],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 1500],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 1500],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 1500],
    //                             ['time' => '11:00 PM - 12:00 AM', 'price' => 1500]
    //                         ],
    //                         'Sunday' => [
    //                             ['time' => '6:00 AM - 7:00 AM', 'price' => 1000],
    //                             ['time' => '7:00 AM - 8:00 AM', 'price' => 1000],
    //                             ['time' => '8:00 AM - 9:00 AM', 'price' => 1000],
    //                             ['time' => '9:00 AM - 10:00 AM', 'price' => 1000],
    //                             ['time' => '1:00 PM - 2:00 PM', 'price' => 1500],
    //                             ['time' => '2:00 PM - 3:00 PM', 'price' => 1500],
    //                             ['time' => '3:00 PM - 4:00 PM', 'price' => 1500],
    //                             ['time' => '4:00 PM - 5:00 PM', 'price' => 1500],
    //                             ['time' => '5:00 PM - 6:00 PM', 'price' => 1500],
    //                             ['time' => '6:00 PM - 7:00 PM', 'price' => 1500],
    //                             ['time' => '7:00 PM - 8:00 PM', 'price' => 1500],
    //                             ['time' => '8:00 PM - 9:00 PM', 'price' => 1500],
    //                             ['time' => '9:00 PM - 10:00 PM', 'price' => 1500],
    //                             ['time' => '10:00 PM - 11:00 PM', 'price' => 1500],
    //                             ['time' => '11:00 PM - 12:00 AM', 'price' => 1500]
    //                         ]
    //                     ]
    //                 ]
    //             ];
            
    //     $slot_prices = [];

    //     foreach ($selected_slots as $slot_id) {
    //         $parts = explode('_', $slot_id, 5); 
    //         $court = $parts[1] ?? '';
    //         $category = $parts[2] ?? '';
    //         $day = $parts[3] ?? '';
    //         $time = $parts[4] ?? '';

    //         $price = 0;

    //         if (isset($courts[$court][$category][$day])) {
    //             foreach ($courts[$court][$category][$day] as $slot_option) {
    //                 if (strpos($slot_option['time'], $time) !== false) {
    //                     $price = $slot_option['price'];
    //                     break;
    //                 }
    //             }
    //         }

    //         $slot_prices[$slot_id] = $price;
    //     }
    //     print_r($selected_slots);die;
    //     $total_amount = array_sum($slot_prices);
    //     $convenience_fees = 0;
    //     $session->set('booking_summary', [
    //         'date' => $selected_date,
    //         'courts' => $selected_courts,
    //         'slots' => $selected_slots,
    //         'slot_prices' => $slot_prices,
    //         'amount' => $total_amount
    //     ]);

    //     return view('user/booking_summary_view', [
    //         'selected_date'    => $selected_date,
    //         'selected_courts'  => $selected_courts,
    //         'selected_slots'   => $selected_slots,
    //         'slot_prices'      => $slot_prices,
    //         'total_amount'     => $total_amount,
    //         'convenience_fees' => $convenience_fees
    //     ]);
    // }
    
    public function booking_summary()
    {
        $session = session();
        $request = $this->request;
    
        // Get posted values
        $selected_date   = $request->getPost('selected_date');
        $selected_courts = json_decode($request->getPost('selected_courts'), true) ?? [];
        $selected_slots  = json_decode($request->getPost('selected_slots'), true) ?? [];
        $booking_details = json_decode($request->getPost('booking_details'), true) ?? [];
    
        // Normalize slots into price + meta arrays
        $slot_prices = [];
        $slot_meta   = [];
        $total_price = 0;
    
        foreach ($booking_details as $slot) {
            $slot_id = $slot['id'];
            $price   = (int) ($slot['price'] ?? 0);
    
            $slot_prices[$slot_id] = $price; // price lookup
            $slot_meta[$slot_id] = [
                'court'    => $slot['court']    ?? '',
                'category' => $slot['category'] ?? '',
                'day'      => $slot['day']      ?? '',
                'time'     => $slot['time']     ?? '',
            ];
    
            // add only if selected
            if (in_array($slot_id, $selected_slots)) {
                $total_price += $price;
            }
        }
    
        // Save into session
        session()->set('booking_summary', [
            'date'        => $selected_date,
            'courts'      => $selected_courts,
            'slots'       => $selected_slots,
            'slot_prices' => $slot_prices,
            'slot_meta'   => $slot_meta,
            'amount'      => $total_price,
        ]);
    
        // Pass to view
        return view('user/booking_summary_view', [
            'selected_date'    => $selected_date,
            'selected_courts'  => $selected_courts,
            'selected_slots'   => $selected_slots,
            'booking_details'  => $booking_details,
            'slot_prices'      => $slot_prices,
            'slot_meta'        => $slot_meta,
            'total_price'      => $total_price,
            'convenience_fees' => 0,
            'total_amount'     => $total_price, // add fees later if needed
        ]);
    }


    public function saveBookingSession()
    {
        $input = $this->request->getJSON(true);
        $session = session();

        $session->set([
            'selected_date' => $input['selected_date'],
            'selected_court' => $input['selected_court'],
            'selected_slots' => $input['selected_slots'],
            'total_amount' => $input['total_amount'],
            'booking_summary' => [
                'date' => $input['selected_date'],
                'court' => $input['selected_court'],
                'slots' => $input['selected_slots'],
                'amount' => $input['total_amount'],
            ]
        ]);

        return $this->response->setJSON(['success' => true]);
    }



    public function verifyPayment()
    {
        $session = session();
        $booking = $session->get('booking_summary');
        // echo "<pre>";
        // print_r($booking);die;
        $name = $session->get('name') ?? 'Unknown';
    
        // Decode JSON input safely
        $input = $this->request->getJSON(true);
    
        // If session expired, fallback to input
        if (!$booking && $input) {
            $booking = [
                'date' => $input['selected_date'] ?? null,
                'courts' => $input['selected_courts'] ?? [],
                'slots' => $input['selected_slots'] ?? [],
                'amount' => $input['total_amount'] ?? 0,
            ];
            $name = $input['booked_by'] ?? 'Unknown';
        }
    
        $courts = $booking['courts'] ?? [];
    
        if (!$booking['date'] || empty($courts) || empty($booking['slots'])) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Invalid booking data'
            ]);
        }
    
        $paymentId = $input['razorpay_payment_id'] ?? null;
        $onlinePaid = floatval($input['amount_paid'] ?? 0);
        $cashPaid = floatval($input['cash_amount'] ?? 0);
    
        $model = new \App\Models\BookingModel();
        $model->insert([
            'transaction_id' => $paymentId ?: 'CASH-'.time(),
            'razorpay_payment_id' => $paymentId ?: 'CASH-'.time(),
            'selected_date' => $booking['date'],
            'court_name' => implode(', ', $courts),
            'slots' => json_encode($booking['slots']),
            'amount' => $booking['amount'],
            'booked_by' => $name,
            'online_paid' => $onlinePaid,
            'cash_pending' => $cashPaid,
            'status' => ($onlinePaid>0 && $cashPaid>0) ? 'partial' : 'full',
            'created_at' => date('Y-m-d H:i:s')
        ]);
    
        return $this->response->setJSON([
            'success' => true, 
            'redirect_url' => base_url('/')
        ]);
    }

}

    // public function verifyPayment()
    // {
    //     $session = session();
    
    //     $booking = $session->get('booking_summary');
    //     $name = $session->get('name');
    
    //     $input = $this->request->getJSON(true);
    
    //     if (!$booking || !$name) {
    //         if (!$input) {
    //             return $this->response->setJSON([
    //                 'success' => false,
    //                 'message' => 'Session expired and no input data received.',
    //             ]);
    //         }
    
    //         $booking = [
    //             'date' => $input['selected_date'] ?? null,
    //             'court' => $input['selected_court'] ?? null,
    //             'slots' => $input['selected_slots'] ?? [],
    //             'amount' => $input['total_amount'] ?? 0,
    //         ];
    //         $name = $input['booked_by'] ?? 'Unknown';
    //     }
    
    //     if (!$booking['date'] || !$booking['court'] || empty($booking['slots'])) {
    //         return $this->response->setJSON([
    //             'success' => false,
    //             'message' => 'Invalid booking data.',
    //         ]);
    //     }
    
    //     $paymentId = $input['razorpay_payment_id'] ?? null;
    //     $onlinePaid = floatval($input['amount_paid'] ?? 0);
    //     $cashPaid = floatval($input['cash_amount'] ?? 0);
    
    //     $model = new BookingModel();
    
    //     $model->insert([
    //         'transaction_id' => $paymentId ?: 'CASH-' . time(),
    //         'razorpay_payment_id' => $paymentId ?: 'CASH-' . time(),
    //         'selected_date' => $booking['date'],
    //         'court_name' => $booking['court'],
    //         'slots' => json_encode($booking['slots']),
    //         'amount' => $booking['amount'],
    //         'booked_by' => $name,
    //         'online_paid' => $onlinePaid,
    //         'cash_pending' => $cashPaid,
    //         'status' => $onlinePaid > 0 ? 'partial' : 'full',
    //         'created_at' => date('Y-m-d H:i:s')
    //     ]);
    
    //     return $this->response->setJSON([
    //         'success' => true,
    //         'redirect_url' => base_url('/')
    //     ]);
    // }
    










// namespace App\Controllers;

// use App\Models\BookingModel;
// use Razorpay\Api\Api;

// class BookingController extends BaseController
// {

 
//     public function booking_summary()
//     {

//         $request = service('request');

//         // Get values from POST
//         $selected_date = $request->getPost('selected_date');
//         $selected_court = $request->getPost('selected_court');
//         $selected_slots_json = $request->getPost('selected_slots');
//         $selected_slots = json_decode($selected_slots_json, true) ?? [];



//         // Calculate amount
//         $slot_count = count($selected_slots);
//         $slot_price = 300;
//         $total_amount = $slot_count * $slot_price;



//         return view('user/booking_summary_view', [
//             'selected_date' => $selected_date,
//             'selected_court' => $selected_court,
//             'selected_slots' => $selected_slots,
//             'total_amount' => $total_amount
//         ]);
//     }


//     public function qrcode()
//     {
//         $session = session();
//         $bs = $session->get('booking_summary') ?? [];

//         $booking_data = [
//             'selected_date'  => $bs['date']  ?? null,
//             'selected_court' => $bs['court'] ?? null,
//             'selected_slots' => $bs['slots'] ?? [],
//             'total_amount'   => $bs['amount'] ?? 0,
//         ];

//         return view('user/qrcode_view', [
//             'booking_data'   => $booking_data,
//             'selected_court' => $booking_data['selected_court'],
//             'selected_slots' => $booking_data['selected_slots'],
//             'total_amount'   => $booking_data['total_amount'],
//             'name'           => $session->get('name'),
//         ]);
//     }




//     public function saveBookingSession()
//     {
//         $input   = $this->request->getJSON(true);     // array from JS
//         $session = session();

//         // save both flat keys and the bundled array (handy for other pages)
//         $session->set([
//             'selected_date'   => $input['selected_date'],
//             'selected_court'  => $input['selected_court'],
//             'selected_slots'  => $input['selected_slots'],   // ARRAY
//             'total_amount'    => $input['total_amount'],
//             'booking_summary' => [                          // optional bundle
//                 'date'   => $input['selected_date'],
//                 'court'  => $input['selected_court'],
//                 'slots'  => $input['selected_slots'],
//                 'amount' => $input['total_amount'],
//             ],
//         ]);

//         return $this->response->setJSON(['success' => true]);
//     }





//     public function book_res()
//     {
//         if (!session()->get('logged_in')) {
//             return redirect()->to('/')->with('error', 'Please login to book a court.');
//         }

//         $request = service('request');

//         $transaction_id = $request->getPost('transaction_id');
//         $selected_date = $request->getPost('selected_date');
//         $selected_court = $request->getPost('selected_court');
//         $selected_slots = $this->request->getPost('selected_slots');
//         if (!is_array($selected_slots)) {
//             $selected_slots = [];
//         }

//         $total_amount = $request->getPost('total_amount');

//         $session = session();
//         $name = $session->get('name');

//         $status = 'pending';

//         $db = \Config\Database::connect();
//         $builder = $db->table('book_curt');

//         $existing = $builder
//             ->where('booked_by', $name)
//             ->where('status', $status)
//             ->get()
//             ->getRow();

//         if ($existing) {
//             return view('user/booking_responce_view', [
//                 'transaction_id' => $existing->transaction_id,
//                 'selected_date' => $existing->selected_date,
//                 'selected_court' => $existing->court_name,
//                 'selected_slots' => json_decode($existing->slots),
//                 'total_amount'   => $existing->amount,
//                 'name'           => $existing->booked_by,
//                 'status'         => $existing->status,
//                 'message'        => 'You already have a pending booking. Please complete or cancel it before making a new one.'
//             ]);
//         }

//         $builder->insert([
//             'transaction_id' => $transaction_id,
//             'selected_date' => $selected_date,
//             'court_name'     => $selected_court,
//             'slots'          => json_encode($selected_slots),
//             'amount'         => $total_amount,
//             'booked_by'      => $name,
//             'status'         => $status,
//             'created_at'     => date('Y-m-d H:i:s'),
//         ]);

//         return view('user/booking_responce_view', [
//             'transaction_id' => $transaction_id,
//             'selected_date' => $selected_date,
//             'selected_court' => $selected_court,
//             'selected_slots' => $selected_slots,
//             'total_amount'   => $total_amount,
//             'name'           => $name,
//             'status'         => $status,
//         ]);
//     }





//     public function submit_booking()
//     {
//         if (!session()->get('logged_in')) {
//             return redirect()->to('/')->with('error', 'Please login to book a court.');
//         }

//         $court = $this->request->getPost('selected_court');
//         $slots = json_decode($this->request->getPost('selected_slots'), true);
//         $selectedDate = $this->request->getPost('selected_date');
//         $userId = session()->get('user_id');

//         if ($court && $slots && $selectedDate) {
//             $model = new BookingModel();

//             foreach ($slots as $slotId) {
//                 $model->insert([
//                     'user_id'      => $userId,
//                     'booking_date' => $selectedDate,
//                     'court_name'   => $court,
//                     'time_slot'    => $slotId,
//                     'price'        => 300
//                 ]);
//             }

//             return redirect()->to('booking_summary')->with('success', 'Booking Confirmed!');
//         } else {
//             return redirect()->back()->with('error', 'Please select court, slot, and date.');
//         }
//     }
    
// }
