<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\CourtGroundModel;
use Razorpay\Api\Api;

class BookingApiController extends BaseController
{
    protected $bookingModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
    }
    
    // Save booking session data (POST JSON)
    public function saveBookingSession()
    {
        $rawBody = $this->request->getBody();

        if (empty($rawBody)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Request body is empty',
            ])->setStatusCode(400);
        }

        $input = json_decode($rawBody, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid JSON: ' . json_last_error_msg(),
            ])->setStatusCode(400);
        }

        $session = session();

        $session->set([
            'selected_date' => $input['selected_date'] ?? null,
            'selected_court' => $input['selected_court'] ?? null,
            'selected_slots' => $input['selected_slots'] ?? null,
            'total_amount' => $input['total_amount'] ?? null,
            'booking_summary' => [
                'date' => $input['selected_date'] ?? null,
                'court' => $input['selected_court'] ?? null,
                'slots' => $input['selected_slots'] ?? null,
                'amount' => $input['total_amount'] ?? null,
            ]
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Booking session saved successfully'
        ]);
    }

    // Get booking summary (GET)
    public function getBookingSummary()
    {
        $session = session();

        $data = [
            'selected_date' => $session->get('selected_date'),
            'selected_court' => $session->get('selected_court'),
            'selected_slots' => $session->get('selected_slots'),
            'total_amount' => $session->get('total_amount'),
            'booking_summary' => $session->get('booking_summary'),
        ];

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Booking summary fetched successfully.',
            'data' => $data
        ]);
    }

    // Finalize booking with payment info (POST JSON)
    public function finalizeBooking()
    {
        $session = session();

        $booking = $session->get('booking_summary');
        $bookedBy = $session->get('name') ?? 'Guest';

        if (!$booking) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Booking session expired or not found. Please start over.',
            ])->setStatusCode(400);
        }

        $rawBody = $this->request->getBody();

        if (empty($rawBody)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Request body is empty',
            ])->setStatusCode(400);
        }

        $input = json_decode($rawBody, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid JSON: ' . json_last_error_msg(),
            ])->setStatusCode(400);
        }

        // Validate payment info presence
        if (empty($input['razorpay_payment_id']) && (empty($input['cash_amount']) || floatval($input['cash_amount']) <= 0)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Payment information is required.',
            ])->setStatusCode(400);
        }

        $paymentId = $input['razorpay_payment_id'] ?? null;
        $onlinePaid = floatval($input['amount_paid'] ?? 0);
        $cashPending = floatval($input['cash_amount'] ?? 0);

        $model = new BookingModel();

        $insertData = [
            'transaction_id' => $paymentId ?: 'CASH-' . time(),
            'razorpay_payment_id' => $paymentId ?: 'CASH-' . time(),
            'selected_date' => $booking['date'],
            'court_name' => $booking['court'],
            'slots' => json_encode($booking['slots']),
            'amount' => $booking['amount'],
            'booked_by' => $bookedBy,
            'online_paid' => $onlinePaid,
            'cash_pending' => $cashPending,
            'status' => $onlinePaid > 0 ? 'partial' : 'full',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($model->insert($insertData)) {
            // Clear session booking info
            $session->remove(['selected_date', 'selected_court', 'selected_slots', 'total_amount', 'booking_summary']);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Booking finalized and saved successfully.',
            ]);
        } else {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Failed to save booking. Please try again.',
            ])->setStatusCode(500);
        }
    }
    
    // Hudle

    public function saveAndFinalizeBooking__31_10_2025()
    {
        $session = session();
        $input = $this->request->getJSON(true);
    
        if (empty($input)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Request body is empty',
            ])->setStatusCode(400);
        }
    
        // ✅ Validate payment info
        if (empty($input['razorpay_payment_id']) && (empty($input['cash_amount']) || floatval($input['cash_amount']) <= 0)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Payment information is required.',
            ])->setStatusCode(400);
        }
    
        // ✅ Validate slots
        if (empty($input['selected_slots']) || !is_array($input['selected_slots'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Selected slots are required and should be an array.',
            ])->setStatusCode(400);
        }
    
        $db = \Config\Database::connect();
        $bookedBy = $session->get('name') ?? 'Guest';
    
        $selectedDate = $input['selected_date'] ?? date('Y-m-d');
        $selectedSlots = $input['selected_slots'];
    
        // ✅ Check for duplicate slot conflicts
        $existingBookings = $db->table('book_curt')
            ->where('selected_date', $selectedDate)
            ->whereNotIn('status', ['cancelled'])
            ->get()
            ->getResultArray();
    
        foreach ($existingBookings as $booking) {
            $bookedSlots = json_decode($booking['slots'], true) ?? [];
    
            // foreach ($bookedSlots as $booked) {
            //     foreach ($selectedSlots as $incoming) {
            //         if (
            //             trim(strtolower($booked['court'])) === trim(strtolower($incoming['court'])) &&
            //             trim(strtolower($booked['time'])) === trim(strtolower($incoming['time']))
            //         ) {
            //             // ✅ Return immediately when conflict found
            //             return $this->response->setJSON([
            //                 'success' => false,
            //                 'message' => "Slot already booked: {$incoming['court']} ({$incoming['time']}) on {$selectedDate}",
            //             ])->setStatusCode(409);
            //         }
            //     }
            // }
            foreach ($bookedSlots as $booked) {
                foreach ($selectedSlots as $incoming) {
                    $incomingCourt = is_array($incoming) ? ($incoming['court'] ?? $input['selected_court'] ?? '') : ($input['selected_court'] ?? '');
                    $incomingTime  = is_array($incoming) ? ($incoming['time'] ?? $incoming) : $incoming;
            
                    if (
                        trim(strtolower($booked['court'] ?? '')) === trim(strtolower($incomingCourt)) &&
                        trim(strtolower($booked['time'] ?? '')) === trim(strtolower($incomingTime))
                    ) {
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => "Slot already booked: {$incomingCourt} ({$incomingTime}) on {$selectedDate}",
                        ])->setStatusCode(409);
                    }
                }
            }
        }
    
        // ✅ Prepare data for insertion
        $courtNames = array_unique(array_column($selectedSlots, 'court'));
        $courtList = implode(', ', $courtNames);
    
        $paymentId   = $input['razorpay_payment_id'] ?? null;
        $onlinePaid  = floatval($input['amount_paid'] ?? 0);
        $cashPending = floatval($input['cash_amount'] ?? 0);
    
        $model = new \App\Models\BookingModel();
    
        $insertData = [
            'transaction_id'       => $paymentId ?: 'CASH-' . time(),
            'razorpay_payment_id'  => $paymentId ?: 'CASH-' . time(),
            'selected_date'        => $selectedDate,
            'court_name'           => $courtList,
            'slots'                => json_encode($selectedSlots),
            'amount'               => $input['total_amount'] ?? 0,
            'booked_by'            => $bookedBy,
            'online_paid'          => $onlinePaid,
            'cash_pending'         => $cashPending,
            'status'               => ($onlinePaid > 0 && $cashPending > 0) ? 'partial' : 'full',
            'created_at'           => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s'),
        ];
    
        // ✅ Insert and get inserted ID
        $insertId = $model->insert($insertData);
    
        if ($insertId) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Booking finalized and saved successfully.',
                'data' => [
                    'booking_id'          => $insertId,
                    'transaction_id'      => $insertData['transaction_id'],
                    'razorpay_payment_id' => $insertData['razorpay_payment_id'],
                    'selected_date'       => $insertData['selected_date'],
                    'court_name'          => $insertData['court_name'],
                    'status'              => $insertData['status'],
                    'amount'              => $insertData['amount'],
                    'online_paid'         => $insertData['online_paid'],
                    'cash_pending'        => $insertData['cash_pending'],
                    'booked_by'           => $insertData['booked_by'],
                    'created_at'          => $insertData['created_at'],
                ]
            ]);
        }
    
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to save booking. Please try again.',
        ])->setStatusCode(500);
    }
    
    public function saveAndFinalizeBooking()
    {
        $session = session();
        $input = $this->request->getJSON(true);
    
        if (empty($input)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Request body is empty',
            ])->setStatusCode(400);
        }
    
        // ✅ Validate payment info
        if (empty($input['razorpay_payment_id']) && (empty($input['cash_amount']) || floatval($input['cash_amount']) <= 0)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Payment information is required.',
            ])->setStatusCode(400);
        }
    
        // ✅ Validate booking dates and slots
        if (empty($input['booking_dates']) || !is_array($input['booking_dates'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Booking dates with slots are required.',
            ])->setStatusCode(400);
        }
    
        $db = \Config\Database::connect();
        $bookedBy = $session->get('name') ?? 'Guest';
    
        $paymentId   = $input['razorpay_payment_id'] ?? null;
        $onlinePaid  = floatval($input['amount_paid'] ?? 0);
        $cashPending = floatval($input['cash_amount'] ?? 0);
        $status      = ($onlinePaid > 0 && $cashPending > 0) ? 'partial' : 'full';
    
        $model = new \App\Models\BookingModel();
        $insertedBookings = [];
        $conflicts = [];
    
        // ✅ Loop through each selected date
        foreach ($input['booking_dates'] as $dateGroup) {
            $selectedDate  = $dateGroup['selected_date'] ?? date('Y-m-d');
            $selectedSlots = $dateGroup['selected_slots'] ?? [];
    
            if (empty($selectedSlots)) {
                continue;
            }
    
            // ✅ Fetch existing bookings for this date only once
            $existingBookings = $db->table('book_curt')
                ->where('selected_date', $selectedDate)
                ->whereNotIn('status', ['cancelled'])
                ->get()
                ->getResultArray();
    
            // Convert existing slot data for faster checking
            $bookedLookup = [];
            foreach ($existingBookings as $booking) {
                $bookedSlots = json_decode($booking['slots'], true) ?? [];
                foreach ($bookedSlots as $booked) {
                    $court = strtolower(trim($booked['court'] ?? ''));
                    $time  = strtolower(trim($booked['time'] ?? ''));
                    $bookedLookup["{$court}_{$time}"] = true;
                }
            }
    
            // ✅ Check incoming slots for conflicts
            $newSlots = [];
            foreach ($selectedSlots as $incoming) {
                $incomingCourt = strtolower(trim($incoming['court'] ?? ''));
                $incomingTime  = strtolower(trim($incoming['time'] ?? ''));
    
                if (isset($bookedLookup["{$incomingCourt}_{$incomingTime}"])) {
                    // Conflict found
                    $conflicts[] = [
                        'court' => $incoming['court'],
                        'time' => $incoming['time'],
                        'selected_date' => $selectedDate
                    ];
                } else {
                    $newSlots[] = $incoming;
                }
            }
    
            // ✅ If all slots are already booked, skip insert
            if (empty($newSlots)) {
                continue;
            }
    
            // ✅ Prepare insert data
            $courtNames = array_unique(array_column($newSlots, 'court'));
            $courtList  = implode(', ', $courtNames);
    
            $insertData = [
                'transaction_id'       => $paymentId ?: 'CASH-' . time(),
                'razorpay_payment_id'  => $paymentId ?: 'CASH-' . time(),
                'selected_date'        => $selectedDate,
                'court_name'           => $courtList,
                'slots'                => json_encode($newSlots),
                'amount'               => $input['total_amount'] ?? 0,
                'booked_by'            => $bookedBy,
                'online_paid'          => $onlinePaid,
                'cash_pending'         => $cashPending,
                'status'               => $status,
                'created_at'           => date('Y-m-d H:i:s'),
                'updated_at'           => date('Y-m-d H:i:s'),
            ];
    
            $insertId = $model->insert($insertData);
            if ($insertId) {
                $insertedBookings[] = [
                    'booking_id'          => $insertId,
                    'transaction_id'      => $insertData['transaction_id'],
                    'razorpay_payment_id' => $insertData['razorpay_payment_id'],
                    'selected_date'       => $insertData['selected_date'],
                    'court_name'          => $insertData['court_name'],
                    'status'              => $insertData['status'],
                    'amount'              => $insertData['amount'],
                    'online_paid'         => $insertData['online_paid'],
                    'cash_pending'        => $insertData['cash_pending'],
                    'booked_by'           => $insertData['booked_by'],
                    'created_at'          => $insertData['created_at'],
                ];
            }
        }
    
        // ✅ Handle responses
        if (!empty($conflicts) && empty($insertedBookings)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Some slots already booked',
                'conflicts' => $conflicts
            ])->setStatusCode(409);
        }
    
        if (!empty($conflicts) && !empty($insertedBookings)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Some slots booked successfully. Some were already taken.',
                'booked_slots' => $insertedBookings,
                'conflicts' => $conflicts
            ])->setStatusCode(207); // Multi-status
        }
    
        if (!empty($insertedBookings)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'All bookings saved successfully.',
                'data'    => $insertedBookings,
            ]);
        }
    
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No bookings were saved. Please check your input.',
        ])->setStatusCode(500);
    }

    public function saveAndFinalizeBookinghudle()
    {
        $session = session();
        $input = $this->request->getJSON(true);
    
        if (empty($input)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Request body is empty',
            ])->setStatusCode(400);
        }
    
        // ✅ Validate payment info
        if (empty($input['razorpay_payment_id']) && (empty($input['cash_amount']) || floatval($input['cash_amount']) <= 0)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Payment information is required.',
            ])->setStatusCode(400);
        }
    
        // ✅ Validate booking dates and slots
        if (empty($input['booking_dates']) || !is_array($input['booking_dates'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Booking dates with slots are required.',
            ])->setStatusCode(400);
        }
    
        // ✅ Validate location ID
        if (empty($input['location_id'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Location ID is required for booking.',
            ])->setStatusCode(400);
        }
    
        $locationId = intval($input['location_id']);
        $db = \Config\Database::connect();
        $bookedBy = $session->get('name') ?? 'Guest';
    
        $paymentId   = $input['razorpay_payment_id'] ?? null;
        $onlinePaid  = floatval($input['amount_paid'] ?? 0);
        $cashPending = floatval($input['cash_amount'] ?? 0);
        $status      = ($onlinePaid > 0 && $cashPending > 0) ? 'partial' : 'full';
    
        $model = new \App\Models\BookingModel();
        $insertedBookings = [];
        $conflicts = [];
    
        // ✅ Loop through each selected date
        foreach ($input['booking_dates'] as $dateGroup) {
            $selectedDate  = $dateGroup['selected_date'] ?? date('Y-m-d');
            $selectedSlots = $dateGroup['selected_slots'] ?? [];
    
            if (empty($selectedSlots)) {
                continue;
            }
    
            // ✅ Fetch existing bookings for same date & location
            $existingBookings = $db->table('book_curt')
                ->where('selected_date', $selectedDate)
                ->where('location_id', $locationId)
                ->whereNotIn('status', ['cancelled'])
                ->get()
                ->getResultArray();
    
            // ✅ Build lookup for fast conflict detection
            $bookedLookup = [];
            foreach ($existingBookings as $booking) {
                $bookedSlots = json_decode($booking['slots'], true) ?? [];
                foreach ($bookedSlots as $booked) {
                    $court = strtolower(trim($booked['court'] ?? ''));
                    $time  = strtolower(trim($booked['time'] ?? ''));
                    $bookedLookup["{$court}_{$time}"] = true;
                }
            }
    
            // ✅ Check incoming slots for conflicts
            $newSlots = [];
            foreach ($selectedSlots as $incoming) {
                $incomingCourt = strtolower(trim($incoming['court'] ?? ''));
                $incomingTime  = strtolower(trim($incoming['time'] ?? ''));
    
                if (isset($bookedLookup["{$incomingCourt}_{$incomingTime}"])) {
                    $conflicts[] = [
                        'court' => $incoming['court'],
                        'time' => $incoming['time'],
                        'selected_date' => $selectedDate
                    ];
                } else {
                    $newSlots[] = $incoming;
                }
            }
    
            if (empty($newSlots)) {
                continue; // all slots already booked
            }
    
            // ✅ Prepare insert data
            $courtNames = array_unique(array_column($newSlots, 'court'));
            $courtList  = implode(', ', $courtNames);
    
            $insertData = [
                'transaction_id'       => $paymentId ?: 'CASH-' . time(),
                'razorpay_payment_id'  => $paymentId ?: 'CASH-' . time(),
                'location_id'          => $locationId,
                'selected_date'        => $selectedDate,
                'court_name'           => $courtList,
                'slots'                => json_encode($newSlots),
                'amount'               => $input['total_amount'] ?? 0,
                'booked_by'            => $bookedBy,
                'online_paid'          => $onlinePaid,
                'cash_pending'         => $cashPending,
                'status'               => $status,
                'created_at'           => date('Y-m-d H:i:s'),
                'updated_at'           => date('Y-m-d H:i:s'),
            ];
    
            $insertId = $model->insert($insertData);
    
            if ($insertId) {
                $insertedBookings[] = [
                    'booking_id'          => $insertId,
                    'transaction_id'      => $insertData['transaction_id'],
                    'razorpay_payment_id' => $insertData['razorpay_payment_id'],
                    'selected_date'       => $insertData['selected_date'],
                    'court_name'          => $insertData['court_name'],
                    'location_id'         => $locationId,
                    'status'              => $insertData['status'],
                    'amount'              => $insertData['amount'],
                    'online_paid'         => $insertData['online_paid'],
                    'cash_pending'        => $insertData['cash_pending'],
                    'booked_by'           => $insertData['booked_by'],
                    'created_at'          => $insertData['created_at'],
                ];
            }
        }
    
        // ✅ Response Handling
        if (!empty($conflicts) && empty($insertedBookings)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Some slots already booked for this location.',
                'conflicts' => $conflicts
            ])->setStatusCode(409);
        }
    
        if (!empty($conflicts) && !empty($insertedBookings)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Some slots booked successfully. Some were already taken.',
                'booked_slots' => $insertedBookings,
                'conflicts' => $conflicts
            ])->setStatusCode(207); // Multi-status
        }
    
        if (!empty($insertedBookings)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'All bookings saved successfully.',
                'data'    => $insertedBookings,
            ]);
        }
    
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No bookings were saved. Please check your input.',
        ])->setStatusCode(500);
    }
    
    public function saveAndFinalizeBookingkhelomore()
    {
        $session = session();
        $input = $this->request->getJSON(true);
    
        if (empty($input)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Request body is empty',
            ])->setStatusCode(400);
        }
    
        // ✅ Validate payment info
        if (empty($input['razorpay_payment_id']) && (empty($input['cash_amount']) || floatval($input['cash_amount']) <= 0)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Payment information is required.',
            ])->setStatusCode(400);
        }
    
        // ✅ Validate booking dates and slots
        if (empty($input['booking_dates']) || !is_array($input['booking_dates'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Booking dates with slots are required.',
            ])->setStatusCode(400);
        }
    
        // ✅ Validate location ID
        if (empty($input['location_id'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Location ID is required for booking.',
            ])->setStatusCode(400);
        }
    
        $locationId = intval($input['location_id']);
        $db = \Config\Database::connect();
        $bookedBy = $session->get('name') ?? 'Guest';
    
        $paymentId   = $input['razorpay_payment_id'] ?? null;
        $onlinePaid  = floatval($input['amount_paid'] ?? 0);
        $cashPending = floatval($input['cash_amount'] ?? 0);
        $status      = ($onlinePaid > 0 && $cashPending > 0) ? 'partial' : 'full';
    
        $model = new \App\Models\BookingModel();
        $insertedBookings = [];
        $conflicts = [];
    
        // ✅ Loop through each selected date
        foreach ($input['booking_dates'] as $dateGroup) {
            $selectedDate  = $dateGroup['selected_date'] ?? date('Y-m-d');
            $selectedSlots = $dateGroup['selected_slots'] ?? [];
    
            if (empty($selectedSlots)) {
                continue;
            }
    
            // ✅ Fetch existing bookings for same date & location
            $existingBookings = $db->table('book_curt')
                ->where('selected_date', $selectedDate)
                ->where('location_id', $locationId)
                ->whereNotIn('status', ['cancelled'])
                ->get()
                ->getResultArray();
    
            // ✅ Build lookup for fast conflict detection
            $bookedLookup = [];
            foreach ($existingBookings as $booking) {
                $bookedSlots = json_decode($booking['slots'], true) ?? [];
                foreach ($bookedSlots as $booked) {
                    $court = strtolower(trim($booked['court'] ?? ''));
                    $time  = strtolower(trim($booked['time'] ?? ''));
                    $bookedLookup["{$court}_{$time}"] = true;
                }
            }
    
            // ✅ Check incoming slots for conflicts
            $newSlots = [];
            foreach ($selectedSlots as $incoming) {
                $incomingCourt = strtolower(trim($incoming['court'] ?? ''));
                $incomingTime  = strtolower(trim($incoming['time'] ?? ''));
    
                if (isset($bookedLookup["{$incomingCourt}_{$incomingTime}"])) {
                    $conflicts[] = [
                        'court' => $incoming['court'],
                        'time' => $incoming['time'],
                        'selected_date' => $selectedDate
                    ];
                } else {
                    $newSlots[] = $incoming;
                }
            }
    
            if (empty($newSlots)) {
                continue; // all slots already booked
            }
    
            // ✅ Prepare insert data
            $courtNames = array_unique(array_column($newSlots, 'court'));
            $courtList  = implode(', ', $courtNames);
    
            $insertData = [
                'transaction_id'       => $paymentId ?: 'CASH-' . time(),
                'razorpay_payment_id'  => $paymentId ?: 'CASH-' . time(),
                'location_id'          => $locationId,
                'selected_date'        => $selectedDate,
                'court_name'           => $courtList,
                'slots'                => json_encode($newSlots),
                'amount'               => $input['total_amount'] ?? 0,
                'booked_by'            => $bookedBy,
                'online_paid'          => $onlinePaid,
                'cash_pending'         => $cashPending,
                'status'               => $status,
                'created_at'           => date('Y-m-d H:i:s'),
                'updated_at'           => date('Y-m-d H:i:s'),
            ];
    
            $insertId = $model->insert($insertData);
    
            if ($insertId) {
                $insertedBookings[] = [
                    'booking_id'          => $insertId,
                    'transaction_id'      => $insertData['transaction_id'],
                    'razorpay_payment_id' => $insertData['razorpay_payment_id'],
                    'selected_date'       => $insertData['selected_date'],
                    'court_name'          => $insertData['court_name'],
                    'location_id'         => $locationId,
                    'status'              => $insertData['status'],
                    'amount'              => $insertData['amount'],
                    'online_paid'         => $insertData['online_paid'],
                    'cash_pending'        => $insertData['cash_pending'],
                    'booked_by'           => $insertData['booked_by'],
                    'created_at'          => $insertData['created_at'],
                ];
            }
        }
    
        // ✅ Response Handling
        if (!empty($conflicts) && empty($insertedBookings)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Some slots already booked for this location.',
                'conflicts' => $conflicts
            ])->setStatusCode(409);
        }
    
        if (!empty($conflicts) && !empty($insertedBookings)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Some slots booked successfully. Some were already taken.',
                'booked_slots' => $insertedBookings,
                'conflicts' => $conflicts
            ])->setStatusCode(207); // Multi-status
        }
    
        if (!empty($insertedBookings)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'All bookings saved successfully.',
                'data'    => $insertedBookings,
            ]);
        }
    
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No bookings were saved. Please check your input.',
        ])->setStatusCode(500);
    }

    
    
    // Cancel Booking
    public function cancel($id = null)
    {
        if (!$id) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Booking ID is required'
            ]);
        }

        $booking = $this->bookingModel->find($id);

        if (!$booking) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Booking not found'
            ]);
        }

        if ($booking['status'] === 'cancelled') {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Booking already cancelled'
            ]);
        }

        // Update booking status
        $this->bookingModel->update($id, [
            'status'       => 'cancelled',
            'cancelled_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Booking cancelled successfully',
            'data'    => $this->bookingModel->find($id)
        ]);
    }
    
    
    public function cancelApi__old($id = null)
    {
       
        if (!$id) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Booking ID is required'
            ])->setStatusCode(400);
        }
    
        $booking = $this->bookingModel->find($id);
    
        if (!$booking) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Booking not found'
            ])->setStatusCode(404);
        }
    
        if ($booking['status'] === 'cancelled') {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Booking already cancelled'
            ]);
        }
    
        $refundStatus = null;
        $refundId     = null;
        $refundError  = null;
    
        // 🪙 If Razorpay payment exists, initiate refund
        if (!empty($booking['razorpay_payment_id']) && strpos($booking['razorpay_payment_id'], 'CASH-') === false) {
            try {
                $api = new Api(getenv('razorpay.key_id'), getenv('razorpay.key_secret'));
    
                $paymentId = $booking['razorpay_payment_id'];
                $refund = $api->payment->fetch($paymentId)->refund([
                    'amount' => $booking['amount'] * 100 // amount in paise
                ]);
    
                $refundId = $refund->id;
                $refundStatus = $refund->status;
    
            } catch (\Exception $e) {
                // Handle already-refunded payments gracefully
                if (strpos($e->getMessage(), 'already refunded') !== false) {
                    $refundStatus = 'already_refunded';
                    $refundId = null;
                    $refundError = null; // optional: hide technical message
                } else {
                    $refundError = $e->getMessage();
                }
            }
        }
    
        // 🗃 Update booking status
        $updateData = [
            'status'        => 'cancelled',
            'cancelled_at'  => date('Y-m-d H:i:s'),
            'refund_id'     => $refundId,
            'refund_status' => $refundStatus,
            'refund_error'  => $refundError,
        ];
    
        $this->bookingModel->update($id, $updateData);
    
        $updatedBooking = $this->bookingModel->find($id);
    
        // 🧾 Final Response
        $message = 'Booking cancelled successfully.';
        if ($refundStatus === 'processed') {
            $message .= ' Refund processed via Razorpay.';
        } elseif ($refundStatus === 'already_refunded') {
            $message .= ' Payment was already refunded.';
        }
    
        return $this->response->setJSON([
            'status'  => true,
            'message' => $message,
            'data'    => $updatedBooking,
        ]);
    }
    
    public function cancelApi($id = null)
    {
        if (!$id) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Booking ID is required'
            ])->setStatusCode(400);
        }
    
        $booking = $this->bookingModel->find($id);
    
        if (!$booking) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Booking not found'
            ])->setStatusCode(404);
        }
    
        if ($booking['status'] === 'cancelled') {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Booking already cancelled'
            ]);
        }
    
        $refundStatus = null;
        $refundId     = null;
        $refundError  = null;
    
        // 🪙 Razorpay refund handling
        if (!empty($booking['razorpay_payment_id']) && strpos($booking['razorpay_payment_id'], 'CASH-') === false) {
            try {
                $api = new \Razorpay\Api\Api(getenv('razorpay.key_id'), getenv('razorpay.key_secret'));
    
                $paymentId = $booking['razorpay_payment_id'];
                $refund = $api->payment->fetch($paymentId)->refund([
                    'amount' => $booking['amount'] * 100 
                ]);
    
                $refundId = $refund->id;
                $refundStatus = $refund->status;
    
            } catch (\Exception $e) {
                if (strpos($e->getMessage(), 'already refunded') !== false) {
                    $refundStatus = 'already_refunded';
                } else {
                    $refundError = $e->getMessage();
                }
            }
        }
    
        // 🗃 Update booking status
        $updateData = [
            'status'        => 'cancelled',
            'cancelled_at'  => date('Y-m-d H:i:s'),
            'refund_id'     => $refundId,
            'refund_status' => $refundStatus,
            'refund_error'  => $refundError,
        ];
    
        $this->bookingModel->update($id, $updateData);
    
        $updatedBooking = $this->bookingModel->find($id);
    
        //  Parse and transform slots into clean array
        $slotArray = [];
        if (!empty($updatedBooking['slots'])) {
            $slots = json_decode($updatedBooking['slots'], true);
            $bookingDate = $updatedBooking['selected_date'] ?? date('Y-m-d');
    
            if (is_array($slots)) {
                foreach ($slots as $slotString) {
                    // Normalize underscores (handle __ cases)
                    $slotString = str_replace('__', '_', $slotString);
    
                    // Example: slot_Badminton_Court_1_Prime_Hours_Sun_800_AM_900_AM
                    $parts = explode('_', $slotString);
    
                    // Safety check
                    if (count($parts) < 10) continue;
    
                    // Derive court name
                    $courtId = $parts[1] . '_Court_' . $parts[3];
    
                    // Extract start and end times cleanly
                    // Example parts: [..., Sun, 800, AM, 900, AM]
                    $startRaw = $parts[7];
                    $startMeridian = $parts[8];
                    $endRaw = $parts[9];
                    $endMeridian = $parts[10] ?? '';
    
                    // Format 800 -> 08:00, 930 -> 09:30
                    $formatTime = function ($raw, $meridian) {
                        $raw = str_pad($raw, 4, '0', STR_PAD_LEFT);
                        $hour = intval(substr($raw, 0, -2));
                        $minute = substr($raw, -2);
                        if ($minute == '00') $minute = '00';
                        return sprintf("%d:%02d %s", $hour, intval($minute), strtoupper($meridian));
                    };
    
                    $startFormatted = $formatTime($startRaw, $startMeridian);
                    $endFormatted = $formatTime($endRaw, $endMeridian);
    
                    $slotArray[] = [
                        'court_id' => $courtId,
                        'slot'     => "{$startFormatted} to {$endFormatted}",
                        'date'     => $bookingDate
                    ];
                }
            }
        }
    
        // 🧾 Final Response
        $message = 'Booking cancelled successfully.';
        if ($refundStatus === 'processed') {
            $message .= ' Refund processed via Razorpay.';
        } elseif ($refundStatus === 'already_refunded') {
            $message .= ' Payment was already refunded.';
        }
    
        return $this->response->setJSON([
            'status'  => true,
            'message' => $message,
            'data'    => [
                'booking' => $updatedBooking,
                'slots'   => $slotArray
            ]
        ]);
    }
    
    public function cancelSlotByBookingId($id = null)
    {
        if (!$id) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Booking ID is required'
            ])->setStatusCode(400);
        }
    
        $input = $this->request->getJSON(true);
        $slotsToCancel = $input['slots'] ?? [];
    
        if (empty($slotsToCancel)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'At least one slot must be provided for cancellation'
            ])->setStatusCode(400);
        }
    
        // Fetch booking
        $booking = $this->bookingModel->find($id);
        if (!$booking) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Booking not found'
            ])->setStatusCode(404);
        }
    
        // Decode stored slots (array of strings or array of arrays)
        $slots = json_decode($booking['slots'], true) ?? [];
        if (empty($slots)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No slots found in this booking.'
            ]);
        }
    
        // Normalize comparison function
        $remainingSlots = array_filter($slots, function ($slot) use ($slotsToCancel) {
            // Case 1: slot is system identifier like "slot_Badminton_Court_1_..."
            if (is_string($slot)) {
                foreach ($slotsToCancel as $cancelSlot) {
                    if (stripos($slot, $cancelSlot) !== false) {
                        return false; // remove it
                    }
                }
                return true;
            }
    
            // Case 2: slot is associative array with 'time' or 'court'
            if (is_array($slot)) {
                foreach ($slotsToCancel as $cancelSlot) {
                    // Match time or court+time combination
                    if (
                        (isset($slot['time']) && $slot['time'] === $cancelSlot) ||
                        (isset($slot['court'], $slot['time']) &&
                            ($slot['court'] . ' ' . $slot['time'] === $cancelSlot))
                    ) {
                        return false; // remove it
                    }
                }
            }
    
            return true;
        });
    
        $cancelledCount = count($slots) - count($remainingSlots);
    
        if ($cancelledCount <= 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No matching slots found to cancel.'
            ]);
        }
    
        // Determine status
        $status = ($cancelledCount === count($slots)) ? 'cancelled' : 'partial_cancelled';
    
        // Update booking
        $updateData = [
            'slots'        => json_encode(array_values($remainingSlots)),
            'status'       => $status,
            'updated_at'   => date('Y-m-d H:i:s'),
            'cancelled_at' => ($status === 'cancelled') ? date('Y-m-d H:i:s') : null,
        ];
    
        $this->bookingModel->update($id, $updateData);
    
        return $this->response->setJSON([
            'status'  => true,
            'message' => ($status === 'cancelled')
                ? 'All slots cancelled successfully.'
                : "Partially cancelled {$cancelledCount} slot(s).",
            'data'    => [
                'booking_id'       => $id,
                'remaining_slots'  => array_values($remainingSlots),
                'status'           => $status
            ]
        ]);
    }




    

    
    // public function courts_wise_price()
    // {
    //     $courts = [
    //         'Badminton Court 1' => [
    //             'Happy Hours' => [
    //                 'Monâ€“Fri' => [
    //                     ['time' => '9AMâ€“5PM', 'price' => 200],
    //                     ['time' => '10PMâ€“12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AMâ€“11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PMâ€“11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Monâ€“Fri' => [
    //                     ['time' => '6AMâ€“9AM', 'price' => 300],
    //                     ['time' => '5PMâ€“10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AMâ€“10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AMâ€“12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 2' => [
    //             'Happy Hours' => [
    //                 'Monâ€“Fri' => [
    //                     ['time' => '9AMâ€“5PM', 'price' => 200],
    //                     ['time' => '10PMâ€“12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AMâ€“11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PMâ€“11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Monâ€“Fri' => [
    //                     ['time' => '6AMâ€“9AM', 'price' => 300],
    //                     ['time' => '5PMâ€“10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AMâ€“10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AMâ€“12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 3' => [
    //             'Happy Hours' => [
    //                 'Monâ€“Fri' => [
    //                     ['time' => '9AMâ€“5PM', 'price' => 200],
    //                     ['time' => '10PMâ€“12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AMâ€“11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PMâ€“11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Monâ€“Fri' => [
    //                     ['time' => '6AMâ€“9AM', 'price' => 300],
    //                     ['time' => '5PMâ€“10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AMâ€“10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AMâ€“12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 4' => [
    //             'Happy Hours' => [
    //                 'Monâ€“Fri' => [
    //                     ['time' => '9AMâ€“5PM', 'price' => 200],
    //                     ['time' => '10PMâ€“12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AMâ€“11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PMâ€“11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Monâ€“Fri' => [
    //                     ['time' => '6AMâ€“9AM', 'price' => 300],
    //                     ['time' => '5PMâ€“10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AMâ€“10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AMâ€“12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Pickle Ball (Indoor)' => [
    //             'Happy Hours' => [
    //                 'Monâ€“Fri' => [
    //                     ['time' => '9AMâ€“5PM', 'price' => 400],
    //                     ['time' => '10PMâ€“12AM', 'price' => 400]
    //                 ],
    //                 'Sat' => [['time' => '10AMâ€“11PM', 'price' => 400]],
    //                 'Sun' => [['time' => '12PMâ€“11PM', 'price' => 400]]
    //             ],
    //             'Prime Hours' => [
    //                 'Monâ€“Fri' => [
    //                     ['time' => '6AMâ€“9AM', 'price' => 600],
    //                     ['time' => '5PMâ€“10PM', 'price' => 600]
    //                 ],
    //                 'Sat' => [['time' => '6AMâ€“10AM', 'price' => 600]],
    //                 'Sun' => [['time' => '6AMâ€“12PM', 'price' => 600]]
    //             ]
    //         ],
    //         'BasketBall Court' => [
    //             'Monday to Friday' => [
    //                 ['time' => '6:00 AM â€“ 7:00 AM', 'price' => 750],
    //                 ['time' => '8:00 AM â€“ 5:00 PM', 'price' => 1200],
    //                 ['time' => '10:00 PM â€“ 12:00 AM', 'price' => 1200]
    //             ],
    //             'Saturday' => [
    //                 ['time' => '6:00 AM â€“ 8:00 AM', 'price' => 750],
    //                 ['time' => '10:00 AM â€“ 6:00 PM', 'price' => 1200],
    //                 ['time' => '7:30 PM â€“ 12:00 AM', 'price' => 1200]
    //             ],
    //             'Sunday' => [
    //                 ['time' => '6:00 AM â€“ 8:00 AM', 'price' => 750],
    //                 ['time' => '10:00 AM â€“ 6:00 PM', 'price' => 1200],
    //                 ['time' => '7:30 PM â€“ 12:00 AM', 'price' => 1200]
    //             ]
    //         ],
    //         'Cricket Nets' => [
    //             'Without Bowling Machine' => [
    //                 'Monday' => [['time' => 'All Day', 'price' => 500]],
    //                 'Tuesdayâ€“Saturday' => [
    //                     ['time' => '8:30AMâ€“4:30PM', 'price' => 500],
    //                     ['time' => '7:00PMâ€“12:00AM', 'price' => 800]
    //                 ],
    //                 'Sunday' => [
    //                     ['time' => '6AMâ€“10AM', 'price' => 500],
    //                     ['time' => '1PMâ€“12AM', 'price' => 800]
    //                 ]
    //             ],
    //             'With Bowling Machine' => [
    //                 'Monday' => [['time' => 'All Day', 'price' => 1000]],
    //                 'Tuesdayâ€“Saturday' => [
    //                     ['time' => '8:30AMâ€“4:30PM', 'price' => 1000],
    //                     ['time' => '7:00PMâ€“12:00AM', 'price' => 1500]
    //                 ],
    //                 'Sunday' => [
    //                     ['time' => '6AMâ€“10AM', 'price' => 1000],
    //                     ['time' => '1PMâ€“12AM', 'price' => 1500]
    //                 ]
    //             ]
    //         ]
    //     ];

    //     // Return JSON response
    //     return $this->response->setJSON([
    //         'status' => 'success',
    //         'data'   => $courts,
    //         'message' => 'Slots Available',
    //     ]);
    // }
    
    
    // public function courts_wise_price()
    // {
    //     $db   = \Config\Database::connect();
    //     $date = $this->request->getGet('date') ?? date('Y-m-d');
    
    //     // ðŸ”¹ Fetch booked slots for the given date
    //     $bookedSlots = [];
    //     $query = $db->query("SELECT slots, court_name, status FROM book_curt WHERE selected_date = ?", [$date]);
    //     foreach ($query->getResultArray() as $row) {
    //         $slots = json_decode($row['slots'], true);
    //         $courts = array_map('trim', explode(',', $row['court_name'])); 
    //         if (is_array($slots) && is_array($courts)) {
    //             foreach ($courts as $court) {
    //                 foreach ($slots as $slotId) {
    //                     $bookedSlots[$court][$slotId] = [
    //                         'status' => $row['status']
    //                     ];
    //                 }
    //             }
    //         }
    //     }
        
    //     $courts = [
    //         'Badminton Court 1' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 2' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 3' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Badminton Court 4' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 200],
    //                     ['time' => '10PM–12AM', 'price' => 200]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 300],
    //                     ['time' => '5PM–10PM', 'price' => 300]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
    //             ]
    //         ],
    //         'Pickle Ball (Indoor)' => [
    //             'Happy Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '9AM–5PM', 'price' => 400],
    //                     ['time' => '10PM–12AM', 'price' => 400]
    //                 ],
    //                 'Sat' => [['time' => '10AM–11PM', 'price' => 400]],
    //                 'Sun' => [['time' => '12PM–11PM', 'price' => 400]]
    //             ],
    //             'Prime Hours' => [
    //                 'Mon–Fri' => [
    //                     ['time' => '6AM–9AM', 'price' => 600],
    //                     ['time' => '5PM–10PM', 'price' => 600]
    //                 ],
    //                 'Sat' => [['time' => '6AM–10AM', 'price' => 600]],
    //                 'Sun' => [['time' => '6AM–12PM', 'price' => 600]]
    //             ]
    //         ],
    //         'BasketBall Court' => [
    //             'Monday to Friday' => [
    //                 ['time' => '6:00 AM – 7:00 AM', 'price' => 750],
    //                 ['time' => '8:00 AM – 5:00 PM', 'price' => 1200],
    //                 ['time' => '10:00 PM – 12:00 AM', 'price' => 1200]
    //             ],
    //             'Saturday' => [
    //                 ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
    //                 ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
    //                 ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
    //             ],
    //             'Sunday' => [
    //                 ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
    //                 ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
    //                 ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
    //             ]
    //         ],
    //         'Cricket Nets' => [
    //             'Without Bowling Machine' => [
    //                 'Monday' => [['time' => 'All Day', 'price' => 500]],
    //                 'Tuesday–Saturday' => [
    //                     ['time' => '8:30AM–4:30PM', 'price' => 500],
    //                     ['time' => '7:00PM–12:00AM', 'price' => 800]
    //                 ],
    //                 'Sunday' => [
    //                     ['time' => '6AM–10AM', 'price' => 500],
    //                     ['time' => '1PM–12AM', 'price' => 800]
    //                 ]
    //             ],
    //             'With Bowling Machine' => [
    //                 'Monday' => [['time' => 'All Day', 'price' => 1000]],
    //                 'Tuesday–Saturday' => [
    //                     ['time' => '8:30AM–4:30PM', 'price' => 1000],
    //                     ['time' => '7:00PM–12:00AM', 'price' => 1500]
    //                 ],
    //                 'Sunday' => [
    //                     ['time' => '6AM–10AM', 'price' => 1000],
    //                     ['time' => '1PM–12AM', 'price' => 1500]
    //                 ]
    //             ]
    //         ]
    //     ];
      
    //     $expandedCourts = [];
    
    //     foreach ($courts as $courtName => $categories) {
    //         foreach ($categories as $categoryName => $days) {
    //             foreach ($days as $dayKey => $timeRanges) {
    //                 foreach ($timeRanges as $range) {
    //                     if (isset($range['time'], $range['price'])) {
    //                         $slots = $this->expandTimeSlots(
    //                             $courtName,
    //                             $categoryName,
    //                             $dayKey,
    //                             $range['time'],
    //                             $range['price'],
    //                             $bookedSlots
    //                         );
    //                         $expandedCourts[$courtName][$categoryName][$dayKey] =
    //                             array_merge($expandedCourts[$courtName][$categoryName][$dayKey] ?? [], $slots);
    //                     }
    //                 }
    //             }
    //         }
    //     }
    
    //     return $this->response->setJSON([
    //         'status'  => 'success',
    //         'date'    => $date,
    //         'data'    => $expandedCourts,
    //         'message' => 'Court slots with booking status'
    //     ]);
    // }
    
    //  /**
    //  * Expand time ranges into hourly slots and mark booked slots
    //  */
    // private function expandTimeSlots($courtName, $categoryName, $dayKey, $timeRange, $price, $bookedSlots)
    // {
    //     $slots = [];
    
    //     if (stripos($timeRange, 'All Day') !== false) {
    //         $slotId = $this->normalizeSlotIdForDb($courtName, $categoryName, $dayKey, '12:00 AM', '11:59 PM');
    //         $disabled = isset($bookedSlots[$courtName][$slotId]);
    //         $bookType = $disabled ? $bookedSlots[$courtName][$slotId]['status'] : null;
    
    //         $slots[] = [
    //             'id'        => $slotId,
    //             'time'      => 'All Day',
    //             'price'     => $price,
    //             'disabled'  => $disabled,
    //             'book_type' => $bookType
    //         ];
    //         return $slots;
    //     }
    
    //     $timeRange = str_replace('â€“', '-', $timeRange);
    //     [$start, $end] = array_map('trim', explode('-', $timeRange));
    
    //     $startTime = new \DateTime($start);
    //     $endTime   = new \DateTime($end);
    
    //     if ($endTime <= $startTime) {
    //         $endTime->modify('+1 day');
    //     }
    
    //     while ($startTime < $endTime) {
    //         $slotStart = $startTime->format('g:i A');
    //         $startTime->modify('+1 hour');
    //         $slotEnd = $startTime->format('g:i A');
    
    //         $slotId = $this->normalizeSlotIdForDb($courtName, $categoryName, $dayKey, $slotStart, $slotEnd);
    
    //         $disabled = isset($bookedSlots[$courtName][$slotId]);
    //         $bookType = $disabled ? $bookedSlots[$courtName][$slotId]['status'] : null;
    
    //         $slots[] = [
    //             'id'        => $slotId,
    //             'time'      => "$slotStart - $slotEnd",
    //             'price'     => $price,
    //             'disabled'  => $disabled,
    //             'book_type' => $bookType
    //         ];
    //     }
    
    //     return $slots;
    // }
    
    public function courts_wise_price()
    {
        $db   = \Config\Database::connect();
        $date = $this->request->getGet('date') ?? date('Y-m-d');
    
        // ✅ Fetch booked slots for the given date
        $bookedSlots = [];
        $query = $db->query("SELECT slots, court_name, status FROM book_curt WHERE selected_date = ?", [$date]);
    
        foreach ($query->getResultArray() as $row) {
            $slots = json_decode($row['slots'], true);
            $courts = array_map('trim', explode(',', $row['court_name']));
    
            if (is_array($slots) && is_array($courts)) {
                foreach ($courts as $court) {
                    foreach ($slots as $slot) {
                        // ✅ Each slot is an array, so we check its 'time' key
                        if (isset($slot['time'])) {
                            $timeKey = trim($slot['time']);
                            $bookedSlots[$court][$timeKey] = [
                                'status' => $row['status']
                            ];
                        }
                    }
                }
            }
        }
    
        // ✅ Court structure
        $courts = [
            'Badminton Court 1' => [
                'Happy Hours' => [
                    'Mon–Fri' => [
                        ['time' => '9AM–5PM', 'price' => 200],
                        ['time' => '10PM–12AM', 'price' => 200]
                    ],
                    'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
                    'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
                ],
                'Prime Hours' => [
                    'Mon–Fri' => [
                        ['time' => '6AM–9AM', 'price' => 300],
                        ['time' => '5PM–10PM', 'price' => 300]
                    ],
                    'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
                    'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
                ]
            ],
            'Badminton Court 2' => [
                'Happy Hours' => [
                    'Mon–Fri' => [
                        ['time' => '9AM–5PM', 'price' => 200],
                        ['time' => '10PM–12AM', 'price' => 200]
                    ],
                    'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
                    'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
                ],
                'Prime Hours' => [
                    'Mon–Fri' => [
                        ['time' => '6AM–9AM', 'price' => 300],
                        ['time' => '5PM–10PM', 'price' => 300]
                    ],
                    'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
                    'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
                ]
            ],
            'Badminton Court 3' => [
                'Happy Hours' => [
                    'Mon–Fri' => [
                        ['time' => '9AM–5PM', 'price' => 200],
                        ['time' => '10PM–12AM', 'price' => 200]
                    ],
                    'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
                    'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
                ],
                'Prime Hours' => [
                    'Mon–Fri' => [
                        ['time' => '6AM–9AM', 'price' => 300],
                        ['time' => '5PM–10PM', 'price' => 300]
                    ],
                    'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
                    'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
                ]
            ],
            'Badminton Court 4' => [
                'Happy Hours' => [
                    'Mon–Fri' => [
                        ['time' => '9AM–5PM', 'price' => 200],
                        ['time' => '10PM–12AM', 'price' => 200]
                    ],
                    'Sat' => [['time' => '10AM–11PM', 'price' => 200]],
                    'Sun' => [['time' => '12PM–11PM', 'price' => 200]]
                ],
                'Prime Hours' => [
                    'Mon–Fri' => [
                        ['time' => '6AM–9AM', 'price' => 300],
                        ['time' => '5PM–10PM', 'price' => 300]
                    ],
                    'Sat' => [['time' => '6AM–10AM', 'price' => 300]],
                    'Sun' => [['time' => '6AM–12PM', 'price' => 300]]
                ]
            ],
            'Pickle Ball (Indoor)' => [
                'Happy Hours' => [
                    'Mon–Fri' => [
                        ['time' => '9AM–5PM', 'price' => 400],
                        ['time' => '10PM–12AM', 'price' => 400]
                    ],
                    'Sat' => [['time' => '10AM–11PM', 'price' => 400]],
                    'Sun' => [['time' => '12PM–11PM', 'price' => 400]]
                ],
                'Prime Hours' => [
                    'Mon–Fri' => [
                        ['time' => '6AM–9AM', 'price' => 600],
                        ['time' => '5PM–10PM', 'price' => 600]
                    ],
                    'Sat' => [['time' => '6AM–10AM', 'price' => 600]],
                    'Sun' => [['time' => '6AM–12PM', 'price' => 600]]
                ]
            ],
            'BasketBall Court' => [
                'Monday to Friday' => [
                    ['time' => '6:00 AM – 7:00 AM', 'price' => 750],
                    ['time' => '8:00 AM – 5:00 PM', 'price' => 1200],
                    ['time' => '10:00 PM – 12:00 AM', 'price' => 1200]
                ],
                'Saturday' => [
                    ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
                    ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
                    ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
                ],
                'Sunday' => [
                    ['time' => '6:00 AM – 8:00 AM', 'price' => 750],
                    ['time' => '10:00 AM – 6:00 PM', 'price' => 1200],
                    ['time' => '7:30 PM – 12:00 AM', 'price' => 1200]
                ]
            ],
            'Cricket Nets' => [
                'Without Bowling Machine' => [
                    'Monday' => [['time' => 'All Day', 'price' => 500]],
                    'Tuesday–Saturday' => [
                        ['time' => '8:30AM–4:30PM', 'price' => 500],
                        ['time' => '7:00PM–12:00AM', 'price' => 800]
                    ],
                    'Sunday' => [
                        ['time' => '6AM–10AM', 'price' => 500],
                        ['time' => '1PM–12AM', 'price' => 800]
                    ]
                ],
                'With Bowling Machine' => [
                    'Monday' => [['time' => 'All Day', 'price' => 1000]],
                    'Tuesday–Saturday' => [
                        ['time' => '8:30AM–4:30PM', 'price' => 1000],
                        ['time' => '7:00PM–12:00AM', 'price' => 1500]
                    ],
                    'Sunday' => [
                        ['time' => '6AM–10AM', 'price' => 1000],
                        ['time' => '1PM–12AM', 'price' => 1500]
                    ]
                ]
            ]
        ];
    
        // ✅ Expand all courts with booking info
        $expandedCourts = [];
    
        foreach ($courts as $courtName => $categories) {
            foreach ($categories as $categoryName => $days) {
                foreach ($days as $dayKey => $timeRanges) {
                    foreach ($timeRanges as $range) {
                        if (isset($range['time'], $range['price'])) {
                            $slots = $this->expandTimeSlots(
                                $courtName,
                                $categoryName,
                                $dayKey,
                                $range['time'],
                                $range['price'],
                                $bookedSlots
                            );
                            $expandedCourts[$courtName][$categoryName][$dayKey] =
                                array_merge($expandedCourts[$courtName][$categoryName][$dayKey] ?? [], $slots);
                        }
                    }
                }
            }
        }
    
        return $this->response->setJSON([
            'status'  => 'success',
            'date'    => $date,
            'data'    => $expandedCourts,
            'message' => 'Court slots with booking status'
        ]);
    }


    /**
     * Expand time ranges into hourly slots and mark booked ones
     */
    private function expandTimeSlots($courtName, $categoryName, $dayKey, $timeRange, $price, $bookedSlots)
    {
        $slots = [];
    
        if (stripos($timeRange, 'All Day') !== false) {
            $disabled = isset($bookedSlots[$courtName]['All Day']);
            $bookType = $disabled ? $bookedSlots[$courtName]['All Day']['status'] : null;
    
            $slots[] = [
                'time'      => 'All Day',
                'price'     => $price,
                'disabled'  => $disabled,
                'book_type' => $bookType
            ];
            return $slots;
        }
    
        $timeRange = str_replace(['–', 'â€“'], '-', $timeRange);
        [$start, $end] = array_map('trim', explode('-', $timeRange));
    
        $startTime = new \DateTime($start);
        $endTime   = new \DateTime($end);
    
        if ($endTime <= $startTime) {
            $endTime->modify('+1 day');
        }
    
        while ($startTime < $endTime) {
            $slotStart = $startTime->format('g:i A');
            $startTime->modify('+1 hour');
            $slotEnd = $startTime->format('g:i A');
            $slotTime = "$slotStart to $slotEnd";
    
            $disabled = isset($bookedSlots[$courtName][$slotTime]);
            $bookType = $disabled ? $bookedSlots[$courtName][$slotTime]['status'] : null;
    
            $slots[] = [
                'time'      => $slotTime,
                'price'     => $price,
                'disabled'  => $disabled,
                'book_type' => $bookType
            ];
        }
    
        return $slots;
    }


    /**
     * Generate slot ID exactly like DB format
     */
    private function normalizeSlotIdForDb($courtName, $category, $day, $startTime, $endTime)
    {
        $courtName = str_replace(' ', '_', $courtName);
        $category  = str_replace(' ', '_', $category);
        $day       = str_replace(['â€“', '-'], '', $day);
    
        $formatTime = function($time) {
            $dt = new \DateTime($time);
            return $dt->format('g') . $dt->format('i') . '_' . $dt->format('A');
        };
    
        $start = $formatTime($startTime);
        $end   = $formatTime($endTime);
    
        return "slot_{$courtName}_{$category}_{$day}_{$start}__{$end}";
    }
    


    public function booking_summary_app___()
    {
        $session = session();
        $request = $this->request;

        // Get inputs
        $selected_date   = $request->getPost('selected_date');
        $selected_courts = json_decode($request->getPost('selected_courts'), true) ?? [];
        $selected_slots  = json_decode($request->getPost('selected_slots'), true) ?? [];

        $selected_courts = is_array($selected_courts) ? $selected_courts : [$selected_courts];
        $selected_slots  = is_array($selected_slots) ? $selected_slots : [$selected_slots];

        // Define court slots + pricing
        $courts = [
            'Badminton Court 1' => [
                'Happy Hours' => [
                    'Monâ€“Fri' => [
                        ['time' => '9AMâ€“5PM', 'price' => 200],
                        ['time' => '10PMâ€“12AM', 'price' => 200]
                    ],
                    'Sat' => [['time' => '10AMâ€“11PM', 'price' => 200]],
                    'Sun' => [['time' => '12PMâ€“11PM', 'price' => 200]]
                ],
                'Prime Hours' => [
                    'Monâ€“Fri' => [
                        ['time' => '6AMâ€“9AM', 'price' => 300],
                        ['time' => '5PMâ€“10PM', 'price' => 300]
                    ],
                    'Sat' => [['time' => '6AMâ€“10AM', 'price' => 300]],
                    'Sun' => [['time' => '6AMâ€“12PM', 'price' => 300]]
                ]
            ],
            'Badminton Court 2' => [
                'Happy Hours' => [
                    'Monâ€“Fri' => [
                        ['time' => '9AMâ€“5PM', 'price' => 200],
                        ['time' => '10PMâ€“12AM', 'price' => 200]
                    ],
                    'Sat' => [['time' => '10AMâ€“11PM', 'price' => 200]],
                    'Sun' => [['time' => '12PMâ€“11PM', 'price' => 200]]
                ],
                'Prime Hours' => [
                    'Monâ€“Fri' => [
                        ['time' => '6AMâ€“9AM', 'price' => 300],
                        ['time' => '5PMâ€“10PM', 'price' => 300]
                    ],
                    'Sat' => [['time' => '6AMâ€“10AM', 'price' => 300]],
                    'Sun' => [['time' => '6AMâ€“12PM', 'price' => 300]]
                ]
            ],
            'Badminton Court 3' => [
                'Happy Hours' => [
                    'Monâ€“Fri' => [
                        ['time' => '9AMâ€“5PM', 'price' => 200],
                        ['time' => '10PMâ€“12AM', 'price' => 200]
                    ],
                    'Sat' => [['time' => '10AMâ€“11PM', 'price' => 200]],
                    'Sun' => [['time' => '12PMâ€“11PM', 'price' => 200]]
                ],
                'Prime Hours' => [
                    'Monâ€“Fri' => [
                        ['time' => '6AMâ€“9AM', 'price' => 300],
                        ['time' => '5PMâ€“10PM', 'price' => 300]
                    ],
                    'Sat' => [['time' => '6AMâ€“10AM', 'price' => 300]],
                    'Sun' => [['time' => '6AMâ€“12PM', 'price' => 300]]
                ]
            ],
            'Badminton Court 4' => [
                'Happy Hours' => [
                    'Monâ€“Fri' => [
                        ['time' => '9AMâ€“5PM', 'price' => 200],
                        ['time' => '10PMâ€“12AM', 'price' => 200]
                    ],
                    'Sat' => [['time' => '10AMâ€“11PM', 'price' => 200]],
                    'Sun' => [['time' => '12PMâ€“11PM', 'price' => 200]]
                ],
                'Prime Hours' => [
                    'Monâ€“Fri' => [
                        ['time' => '6AMâ€“9AM', 'price' => 300],
                        ['time' => '5PMâ€“10PM', 'price' => 300]
                    ],
                    'Sat' => [['time' => '6AMâ€“10AM', 'price' => 300]],
                    'Sun' => [['time' => '6AMâ€“12PM', 'price' => 300]]
                ]
            ],
            'Pickle Ball (Indoor)' => [
                'Happy Hours' => [
                    'Monâ€“Fri' => [
                        ['time' => '9AMâ€“5PM', 'price' => 400],
                        ['time' => '10PMâ€“12AM', 'price' => 400]
                    ],
                    'Sat' => [['time' => '10AMâ€“11PM', 'price' => 400]],
                    'Sun' => [['time' => '12PMâ€“11PM', 'price' => 400]]
                ],
                'Prime Hours' => [
                    'Monâ€“Fri' => [
                        ['time' => '6AMâ€“9AM', 'price' => 600],
                        ['time' => '5PMâ€“10PM', 'price' => 600]
                    ],
                    'Sat' => [['time' => '6AMâ€“10AM', 'price' => 600]],
                    'Sun' => [['time' => '6AMâ€“12PM', 'price' => 600]]
                ]
            ],
            'BasketBall Court' => [
                'Monday to Friday' => [
                    ['time' => '6:00 AM â€“ 7:00 AM', 'price' => 750],
                    ['time' => '8:00 AM â€“ 5:00 PM', 'price' => 1200],
                    ['time' => '10:00 PM â€“ 12:00 AM', 'price' => 1200]
                ],
                'Saturday' => [
                    ['time' => '6:00 AM â€“ 8:00 AM', 'price' => 750],
                    ['time' => '10:00 AM â€“ 6:00 PM', 'price' => 1200],
                    ['time' => '7:30 PM â€“ 12:00 AM', 'price' => 1200]
                ],
                'Sunday' => [
                    ['time' => '6:00 AM â€“ 8:00 AM', 'price' => 750],
                    ['time' => '10:00 AM â€“ 6:00 PM', 'price' => 1200],
                    ['time' => '7:30 PM â€“ 12:00 AM', 'price' => 1200]
                ]
            ],
            'Cricket Nets' => [
                'Without Bowling Machine' => [
                    'Monday' => [['time' => 'All Day', 'price' => 500]],
                    'Tuesdayâ€“Saturday' => [
                        ['time' => '8:30AMâ€“4:30PM', 'price' => 500],
                        ['time' => '7:00PMâ€“12:00AM', 'price' => 800]
                    ],
                    'Sunday' => [
                        ['time' => '6AMâ€“10AM', 'price' => 500],
                        ['time' => '1PMâ€“12AM', 'price' => 800]
                    ]
                ],
                'With Bowling Machine' => [
                    'Monday' => [['time' => 'All Day', 'price' => 1000]],
                    'Tuesdayâ€“Saturday' => [
                        ['time' => '8:30AMâ€“4:30PM', 'price' => 1000],
                        ['time' => '7:00PMâ€“12:00AM', 'price' => 1500]
                    ],
                    'Sunday' => [
                        ['time' => '6AMâ€“10AM', 'price' => 1000],
                        ['time' => '1PMâ€“12AM', 'price' => 1500]
                    ]
                ]
            ]
        ];

        $slot_prices = [];

        foreach ($selected_slots as $slot_id) {
            // Slot ID format: slot_Court_Category_Day_Time
            $parts = explode('_', $slot_id, 5); // [slot, Court, Category, Day, Time]
            $court    = $parts[1] ?? '';
            $category = $parts[2] ?? '';
            $day      = $parts[3] ?? '';
            $time     = $parts[4] ?? '';

            $price = 0;

            if (isset($courts[$court][$category][$day])) {
                foreach ($courts[$court][$category][$day] as $slot_option) {
                    if (strpos($slot_option['time'], $time) !== false) {
                        $price = $slot_option['price'];
                        break;
                    }
                }
            }

            $slot_prices[$slot_id] = $price;
        }

        $total_amount     = array_sum($slot_prices);
        $convenience_fees = 0;

        // Save in session (optional for continuity)
        $session->set('booking_summary', [
            'date'        => $selected_date,
            'courts'      => $selected_courts,
            'slots'       => $selected_slots,
            'slot_prices' => $slot_prices,
            'amount'      => $total_amount
        ]);

        // âœ… Return JSON instead of view
        return $this->response->setJSON([
            'status'          => 'success',
            'selected_date'   => $selected_date,
            'selected_courts' => $selected_courts,
            'selected_slots'  => $selected_slots,
            'slot_prices'     => $slot_prices,
            'total_amount'    => $total_amount,
            'convenience_fees'=> $convenience_fees
        ]);
    }
}
