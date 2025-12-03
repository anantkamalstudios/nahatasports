<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TournamentModel;
use App\Models\TournamentSlotModel;
use App\Models\EventBookingModel;
use CodeIgniter\Files\File;


class Tournament extends BaseController
{
    public function tournament()
    {
        $model = new TournamentModel();
        $data['tournaments'] = $model->findAll();
        
        return view('admin/tournament', $data);
    }
    
    public function api_tournaments()
    {
        $model = new \App\Models\TournamentModel();
        $tournaments = $model->findAll();
    
        return $this->response->setJSON([
            'status' => true,
            'data' => $tournaments,
            'message' => 'Tournaments fetched successfully'
        ]);
    }



    
    public function event_pass()
    {
        $session = session();
        $userId = $session->get('user_id'); 
        
        $error = null;
    
        if (!$userId) {
            $error = 'User not logged in.';
            return view('admin/booking_pass', ['bookings' => [], 'passcode' => null, 'error' => $error]);
        }
    
        $userModel       = new \App\Models\UserModel();
        $bookingModel    = new \App\Models\EventBookingModel();
        $tournamentModel = new \App\Models\TournamentModel();
        $slotModel       = new \App\Models\TournamentSlotModel();
    
        // Fetch logged-in user
        $user = $userModel->find($userId);
        if (!$user) {
            $error = 'Invalid user.';
            return view('admin/booking_pass', ['bookings' => [], 'passcode' => null, 'error' => $error]);
        }
    
        // ✅ Passcode logic
        if (!empty($user['passcode'])) {
            $usersWithPasscode = $userModel->where('passcode', $user['passcode'])->findAll();
            $userIds = array_column($usersWithPasscode, 'id');
            $passcode = $user['passcode'];
        } else {
            $userIds = [$userId];
            $passcode = null;
        }
    
        // Fetch bookings
        $bookings = [];
        if (!empty($userIds)) {
            $bookings = $bookingModel->whereIn('user_id', $userIds)->orderBy('id', 'DESC')->findAll();
        }
        
        if (empty($bookings)) {
            $error = 'No bookings found.';
            return view('admin/booking_pass', ['bookings' => [], 'passcode' => $passcode, 'error' => $error]);
        }
    
        $today = date('Y-m-d');
        $validBookings = [];
    
        foreach ($bookings as &$booking) {
            $tournament   = $tournamentModel->find($booking['tournament_id']);
            $slot         = $slotModel->find($booking['slot_id']);
            $bookingUser  = $userModel->find($booking['user_id']); 
    
            if (!$slot || !$bookingUser) continue;
    
            // Only upcoming
            if (strtotime($slot['pass_date']) < strtotime($today)) continue;
    
            $booking['name']             = $bookingUser['name'] ?? '';
            $booking['email']            = $bookingUser['email'] ?? '';
            $booking['tournament_title'] = $tournament['title'] ?? '';
            $booking['tournament_image'] = $tournament['image'] ?? '';
            $booking['slot_name']        = $slot['slot_name'] ?? '-';
            $booking['pass_date']        = $slot['pass_date'] ?? '-';
            $booking['pass_price']       = $slot['pass_price'] ?? '-';
            $booking['pass_type']        = $slot['pass_type'] ?? 'Standard';
            $booking['start_time']       = $slot['start_time'] ?? '-';
            $booking['end_time']         = $slot['end_time'] ?? '-';
            $booking['passcode']         = $passcode;
    
            // ✅ Generate QR if missing
            if (empty($booking['qr_code'])) {
                $qrPath = FCPATH . 'uploads/qr_codes/';
                if (!is_dir($qrPath)) mkdir($qrPath, 0755, true);
    
                $qrFileName = 'booking_' . $booking['id'] . '.png';
                $qrFilePath = $qrPath . $qrFileName;
    
                $qrData = "Booking Confirmation\nName: {$booking['name']}\nEmail: {$booking['email']}\nMembers: {$booking['members_count']}\nTournament: {$booking['tournament_title']}\nDate: {$booking['pass_date']}\nSlot: {$booking['slot_name']} ({$booking['start_time']} - {$booking['end_time']})";
    
                $qrCode = new \Endroid\QrCode\QrCode($qrData);
                $qrCode->setSize(250);
                $qrCode->writeFile($qrFilePath);
    
                $bookingModel->update($booking['id'], ['qr_code' => 'uploads/qr_codes/' . $qrFileName]);
                $booking['qr_code'] = 'uploads/qr_codes/' . $qrFileName;
            }
    
            $validBookings[] = $booking;
        }
    
        if (empty($validBookings)) {
            $error = 'No upcoming bookings found.';
            return view('admin/booking_pass', ['bookings' => [], 'passcode' => $passcode, 'error' => $error]);
        }
    
        return view('admin/booking_pass', [
            'bookings' => $validBookings,
            'passcode' => $passcode,
            'error'    => null
        ]);
    }
    
    public function get_booking_by_passcode()
    {
        // Get JSON input
        $input = $this->request->getJSON(true); 
        $passcode = $input['passcode'] ?? null;
        
        if (!$passcode) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Passcode is required',
                'data' => null
            ]);
        }
    
        $userModel       = new \App\Models\UserModel();
        $bookingModel    = new \App\Models\EventBookingModel();
        $tournamentModel = new \App\Models\TournamentModel();
        $slotModel       = new \App\Models\TournamentSlotModel();
    
        // Fetch user by passcode
        // $user = $userModel->where('passcode', $passcode)->first();
        $user = $userModel->where('id', $passcode)->first();
    
        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => false,
                'message' => 'Invalid passcode',
                'data' => null
            ]);
        }
    
        // The user ID to fetch bookings
        $userId = $user['id'];
        
        // Fetch all bookings for this user
        $bookings = $bookingModel->where('user_id', $userId)->orderBy('id', 'DESC')->findAll();
    
        if (empty($bookings)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => false,
                'message' => 'No bookings found for this user',
                'data' => null
            ]);
        }  
        
    
        foreach ($bookings as &$booking) {
            // Tournament details
            $tournament = $tournamentModel->find($booking['tournament_id']);
            $booking['tournament_title'] = $tournament['title'] ?? '';
    
            // Slot details
            $slot = $slotModel->find($booking['slot_id']);
            $booking['slot_name']  = $slot['slot_name'] ?? '-';
            $booking['pass_date'] = $slot['pass_date'] ?? '-';
            $booking['pass_price'] = $slot['pass_price'] ?? '-';
            $booking['start_time'] = $slot['start_time'] ?? '-';
            $booking['end_time']   = $slot['end_time'] ?? '-';
    
            // Ensure QR code exists
            if (empty($booking['qr_code'])) {
                $qrPath = WRITEPATH . 'uploads/qr_codes/';
                if (!is_dir($qrPath)) mkdir($qrPath, 0755, true);
    
                $qrFileName = 'booking_' . $booking['id'] . '.png';
                $qrFilePath = $qrPath . $qrFileName;
    
                $qrData = "Booking Confirmation\nName: {$user['name']}\nEmail: {$user['email']}\nMembers: {$booking['members_count']}\nTournament: {$booking['tournament_title']}\nDate: {$booking['pass_date']}\nSlot: {$booking['slot_name']} ({$booking['start_time']} - {$booking['end_time']})";
    
                $qrCode = new \Endroid\QrCode\QrCode($qrData);
                $qrCode->setSize(250);
                $qrCode->writeFile($qrFilePath);
    
                $qrPathDb = 'writable/uploads/qr_codes/' . $qrFileName;
                $bookingModel->update($booking['id'], ['qr_code' => $qrPathDb]);
                $booking['qr_code'] = ($qrPathDb);
            } else {
                $booking['qr_code'] = ($booking['qr_code']);
            }
        }
    
        return $this->response->setStatusCode(200)->setJSON([
            'status' => true,
            'message' => 'Bookings retrieved successfully',
            'data' => [
                'user' => [
                    'id' => $userId,
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'passcode' => $user['passcode']
                ],
                'bookings' => $bookings
            ]
        ]);
    }


    public function add_tournament()
    {
        return view('admin/add_tournament');
    }

    public function save_tournament()
    {
    $tournamentModel = new TournamentModel();
    $slotModel       = new TournamentSlotModel();

    $image   = $this->request->getFile('image');
    $title   = $this->request->getPost('title');
    $content = $this->request->getPost('content');
    // $allowed_members = $this->request->getPost('allowed_members');
    $slots   = $this->request->getPost('slots'); // Nested array

    if ($image && $image->isValid() && !$image->hasMoved()) {
        $newName = $image->getRandomName();
        $image->move('uploads/tournament/', $newName);

        // Save tournament
        $tournamentId = $tournamentModel->insert([
            'image'           => 'uploads/tournament/' . $newName,
            'title'           => $title,
            'content'         => $content,
            // 'allowed_members' => $allowed_members,
        ]);

        // Save slots if provided
        if (!empty($slots) && is_array($slots)) {
            foreach ($slots as $slot) {
                if (
                    !empty($slot['name']) &&
                    !empty($slot['pass_date']) &&
                    !empty($slot['pass_price']) &&
                    !empty($slot['start_time']) &&
                    !empty($slot['end_time'])
                ) {
                    $slotModel->insert([
                        'tournament_id' => $tournamentId,
                        'slot_name'     => $slot['name'],
                        'pass_date'     => $slot['pass_date'],
                        'pass_price'    => $slot['pass_price'],
                        'pass_type'    => $slot['pass_type'],
                        'start_time'    => $slot['start_time'],
                        'end_time'      => $slot['end_time'],
                    ]);
                }
            }
        }

        return redirect()->to('/tournament')->with('success', 'Tournament added successfully!');
    }

    return redirect()->back()->with('error', 'Image upload failed!');
}

    
    public function edit_tournament($id)
    {
        $model = new \App\Models\TournamentModel();
        $slotModel = new \App\Models\TournamentSlotModel();
    
        // Fetch tournament
        $tournament = $model->find($id);
    
        if (!$tournament) {
            return redirect()->to('/admin/tournament')->with('error', 'Tournament not found.');
        }
    
        // Fetch related slots
        $slots = $slotModel->where('tournament_id', $id)->findAll();
    
        // Pass data to view
        return view('admin/edit_tournament', [
            'tournament' => $tournament,
            'slots'      => $slots
        ]);
    }
    
    /**
     * API: Get slots for a specific tournament
     * GET /api/tournaments/{id}/slots
     */
    public function getSlots($tournamentId)
    {
        $slotModel = new TournamentSlotModel();
    
        // Fetch related slots
        $slots = $slotModel->where('tournament_id', $tournamentId)->findAll();
    
        if (empty($slots)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No slots found for this tournament.'
            ])->setStatusCode(404);
        }
    
        return $this->response->setJSON([
            'success' => true,
            'tournament_id' => $tournamentId,
            'slots' => $slots
        ]);
    }
    
    public function update_tournament($id)
    {
        $tournamentModel = new TournamentModel();
        $slotModel       = new TournamentSlotModel();
    
        $tournament = $tournamentModel->find($id);
    
        if (!$tournament) {
            return redirect()->to('/tournament')->with('error', 'Tournament not found.');
        }
    
        $imageFile = $this->request->getFile('image');
    
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            // delete old image if exists
            if (!empty($tournament['image']) && file_exists(FCPATH . $tournament['image'])) {
                unlink(FCPATH . $tournament['image']);
            }
    
            $newName = $imageFile->getRandomName();
            $imageFile->move('uploads/tournament/', $newName);
            $imageName = 'uploads/tournament/' . $newName;
        } else {
            $imageName = $tournament['image']; // keep old image
        }
    
        // Prepare tournament update data
        $data = [
            'image'           => $imageName,
            'title'           => $this->request->getPost('title'),
            'content'         => $this->request->getPost('content'),
            // 'allowed_members' => $this->request->getPost('allowed_members'),
        ];
    
        $tournamentModel->update($id, $data);
    
        // --- Handle slots ---
        $slots = $this->request->getPost('slots');
    
        if (!empty($slots)) {
            // 1. Delete old slots
            $slotModel->where('tournament_id', $id)->delete();
    
            // 2. Insert new slots
            foreach ($slots as $slot) {
                if (!empty($slot['name']) && !empty($slot['start_time']) && !empty($slot['end_time'])) {
                    $slotModel->insert([
                        'tournament_id' => $id,
                        'slot_name'     => $slot['name'],
                        'pass_date'     => $slot['pass_date'],
                        'pass_price'    => $slot['pass_price'], 
                        'pass_type'    => $slot['pass_type'], 
                        'start_time'    => $slot['start_time'],
                        'end_time'      => $slot['end_time'],
                    ]);
                }
            }
        }
    
        return redirect()->to('/tournament')->with('success', 'Tournament updated successfully.');
    }


    public function delete_tournament($id)
    {
        $model = new TournamentModel();
        $model->delete($id);
        return redirect()->to('/tournament')->with('success', 'Tournament deleted successfully.');
    }
    
    // public function initiateBooking($tournamentId)
    // {
    //     $session = session();
    //     $userId = $session->get('user_id');

    //     if (!$userId) {
    //         return redirect()->to('/login')->with('error', 'Please login first.');
    //     }

    //     $tournamentModel = new TournamentModel();
    //     $tournamentSlotModel = new TournamentSlotModel();
    //     $tournament = $tournamentModel->find($tournamentId);

    //     if (!$tournament) {
    //         return redirect()->back()->with('error', 'Tournament not found.');
    //     }

    //     // Get form data
    //     $name = $this->request->getPost('name');
    //     $email = $this->request->getPost('email');
    //     $slotId = $this->request->getPost('slot_id');
    //     $membersCount = (int)$this->request->getPost('members_count');

    //     // Check slot availability
    //     $available = $tournament['allowed_members'] - $tournament['booked_slots'];
    //     if ($membersCount > $available) {
    //         return redirect()->back()->with('error', "Only $available slots are available.");
    //     }

    //     $totalAmount = $tournament['price'] * $membersCount;

    //     // Save pending booking in session
    //     $session->set('pending_booking', [
    //         'tournament_id' => $tournamentId,
    //         'slot_id' => $slotId,
    //         'members_count' => $membersCount,
    //         'name' => $name,
    //         'email' => $email,
    //         'total_amount' => $totalAmount
    //     ]);

    //     return view('user/payment', [
    //         'booking' => $session->get('pending_booking')
    //     ]);
    // }

    // public function verifyPayment()
    // {
    //     $session = session();
    //     $pending = $session->get('pending_booking');

    //     if (!$pending) {
    //         return $this->response->setJSON([
    //             'success' => false,
    //             'message' => 'No pending booking found.'
    //         ]);
    //     }

    //     $input = $this->request->getJSON(true);
    //     $paymentId = $input['razorpay_payment_id'] ?? null;

    //     if (!$paymentId) {
    //         return $this->response->setJSON(['success' => false, 'message' => 'Payment failed']);
    //     }

    //     $bookingModel = new EventBookingModel();
    //     $tournamentModel = new TournamentModel();
    //     $tournamentSlotModel = new TournamentSlotModel();

    //     $tournament = $tournamentModel->find($pending['tournament_id']);
    //     $slot = $tournamentSlotModel->find($pending['slot_id']);

    //     // Insert booking
    //     $bookingId = $bookingModel->insert([
    //         'user_id' => session()->get('user_id'),
    //         'tournament_id' => $pending['tournament_id'],
    //         'slot_id' => $pending['slot_id'],
    //         'members_count' => $pending['members_count'],
    //         'name' => $pending['name'],
    //         'email' => $pending['email'],
    //         'amount' => $pending['total_amount'],
    //         'razorpay_payment_id' => $paymentId,
    //         'status' => 'paid',
    //         'created_at' => date('Y-m-d H:i:s')
    //     ]);

    //     // Update booked slots
    //     $tournamentModel->update($pending['tournament_id'], [
    //         'booked_slots' => $tournament['booked_slots'] + $pending['members_count']
    //     ]);

    //     // Generate QR code
    //     $qrContent = "Booking Confirmation\nName: {$pending['name']}\nEmail: {$pending['email']}\nMembers: {$pending['members_count']}\nTournament: {$tournament['title']}\nDate: {$tournament['tournament_date']}\nSlot: {$slot['slot_name']} ({$slot['start_time']} - {$slot['end_time']})";
    //     $qrLink = 'https://quickchart.io/qr?text=' . urlencode($qrContent) . '&size=250&margin=5&format=png';

    //     $bookingModel->update($bookingId, ['qr_code' => $qrLink]);

    //     $session->remove('pending_booking');

    //     return $this->response->setJSON([
    //         'success' => true,
    //         'redirect_url' => base_url('tournaments/pass/'.$bookingId)
    //     ]);
    // }
    
    public function initiateBooking($tournamentId)
    {
        $session = session();
        $userId = $session->get('user_id');
    
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Please login first.');
        }
    
        $tournamentModel = new TournamentModel();
        $tournamentSlotModel = new TournamentSlotModel();
    
        $tournament = $tournamentModel->find($tournamentId);
        if (!$tournament) {
            return redirect()->back()->with('error', 'Tournament not found.');
        }
    
        // Get form data
        $name          = $this->request->getPost('name');
        $email         = $this->request->getPost('email');
        $slotId        = $this->request->getPost('slot_id');
        $membersCount  = (int)$this->request->getPost('members_count');
    
        // Validate slot
        $slot = $tournamentSlotModel->find($slotId);
        if (!$slot || $slot['tournament_id'] != $tournamentId) {
            return redirect()->back()->with('error', 'Invalid slot selected.');
        }
    
        // Check slot availability
        // $available = $tournament['allowed_members'] - $tournament['booked_slots'];
        // if ($membersCount > $available) {
        //     return redirect()->back()->with('error', "Only $available slots are available.");
        // }
    
        // ✅ Calculate from selected slot price
        $totalAmount = $slot['pass_price'] * $membersCount;
    
        // Save pending booking in session
        $session->set('pending_booking', [
            'tournament_id' => $tournamentId,
            'slot_id'       => $slotId,
            'members_count' => $membersCount,
            'name'          => $name,
            'email'         => $email,
            'total_amount'  => $totalAmount,
            'slot_price'    => $slot['pass_price'],   
            'slot_name'     => $slot['slot_name'],
            'slot_date'     => $slot['pass_date'],
            'start_time'    => $slot['start_time'],
            'end_time'      => $slot['end_time'],
        ]);
    
        return view('user/payment', [
            'booking' => $session->get('pending_booking')
        ]);
    }
    
    // public function verifyPayment()
    // {
    //     $session = session();
    //     $pending = $session->get('pending_booking');
    
    //     if (!$pending) {
    //         return $this->response->setJSON([
    //             'success' => false,
    //             'message' => 'No pending booking found.'
    //         ]);
    //     }
    
    //     $input     = $this->request->getJSON(true);
    //     $paymentId = $input['razorpay_payment_id'] ?? null;
    
    //     if (!$paymentId) {
    //         return $this->response->setJSON(['success' => false, 'message' => 'Payment failed']);
    //     }
    
    //     $bookingModel      = new EventBookingModel();
    //     $tournamentModel   = new TournamentModel();
    //     $tournamentSlotModel = new TournamentSlotModel();
    
    //     $tournament = $tournamentModel->find($pending['tournament_id']);
    //     $slot       = $tournamentSlotModel->find($pending['slot_id']);
    
    //     // Insert booking (save slot-based price)
    //     $bookingId = $bookingModel->insert([
    //         'user_id'            => session()->get('user_id'),
    //         'tournament_id'      => $pending['tournament_id'],
    //         'slot_id'            => $pending['slot_id'],
    //         'members_count'      => $pending['members_count'],
    //         'name'               => $pending['name'],
    //         'email'              => $pending['email'],
    //         'amount'             => $pending['total_amount'],
    //         'razorpay_payment_id'=> $paymentId,
    //         'status'             => 'paid',
    //         'created_at'         => date('Y-m-d H:i:s')
    //     ]);
    
    //     // Update booked slots count
    //     $tournamentModel->update($pending['tournament_id'], [
    //         'booked_slots' => $tournament['booked_slots'] + $pending['members_count']
    //     ]);
    
    //     // Generate QR content (slot-based)
    //     $qrContent = "Booking Confirmation\n"
    //         . "Name: {$pending['name']}\n"
    //         . "Email: {$pending['email']}\n"
    //         . "Members: {$pending['members_count']}\n"
    //         . "Tournament: {$tournament['title']}\n"
    //         . "Date: {$pending['slot_date']}\n"
    //         . "Slot: {$pending['slot_name']} ({$pending['start_time']} - {$pending['end_time']})\n"
    //         . "Price per Member: ₹{$pending['slot_price']}";
    
    //     $qrLink = 'https://quickchart.io/qr?text=' . urlencode($qrContent) . '&size=250&margin=5&format=png';
    
    //     $bookingModel->update($bookingId, ['qr_code' => $qrLink]);
    
    //     $session->remove('pending_booking');
    
    //     return $this->response->setJSON([
    //         'success'      => true,
    //         'redirect_url' => base_url('tournaments/pass/'.$bookingId)
    //     ]);
    // }
    
    public function verifyPayment()
{
    $session = session();
    $pending = $session->get('pending_booking');

    if (!$pending) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'No pending booking found.'
        ]);
    }

    try {
        $input = $this->request->getJSON(true);
        $paymentId = $input['razorpay_payment_id'] ?? null;

        if (!$paymentId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Payment failed or invalid.'
            ]);
        }

        // Debug input and session data
        log_message('debug', 'Payment input: ' . print_r($input, true));
        log_message('debug', 'Pending booking data: ' . print_r($pending, true));

        $bookingModel        = new EventBookingModel();
        $tournamentModel     = new TournamentModel();
        $tournamentSlotModel = new TournamentSlotModel();

        $tournament = $tournamentModel->find($pending['tournament_id']);
        $slot       = $tournamentSlotModel->find($pending['slot_id']);

        if (!$tournament || !$slot) {
            log_message('error', 'Tournament or slot not found.');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tournament or slot not found.'
            ]);
        }

        // Insert booking
        $bookingData = [
            'user_id'             => $session->get('user_id'),
            'tournament_id'       => $pending['tournament_id'],
            'slot_id'             => $pending['slot_id'],
            'members_count'       => $pending['members_count'],
            'name'                => $pending['name'],
            'email'               => $pending['email'],
            'amount'              => $pending['total_amount'],
            'razorpay_payment_id' => $paymentId,
            'status'              => 'paid',
            'created_at'          => date('Y-m-d H:i:s')
        ];

        log_message('debug', 'Booking insert data: ' . print_r($bookingData, true));

        $bookingId = $bookingModel->insert($bookingData);

        if (!$bookingId) {
            log_message('error', 'Booking insert failed. Errors: ' . print_r($bookingModel->errors(), true));
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create booking.'
            ]);
        }

        log_message('debug', 'Booking inserted successfully. ID: ' . $bookingId);

        // Update tournament booked slots
        // $updated = $tournamentModel->update($pending['tournament_id'], [
        //     'booked_slots' => $tournament['booked_slots'] + $pending['members_count']
        // ]);

        // if (!$updated) {
        //     log_message('error', 'Failed to update tournament booked_slots.');
        // }

        // Generate QR content
        $qrContent = "Booking Confirmation\n"
            . "Name: {$pending['name']}\n"
            . "Email: {$pending['email']}\n"
            . "Members: {$pending['members_count']}\n"
            . "Tournament: {$tournament['title']}\n"
            . "Date: {$pending['slot_date']}\n"
            . "Slot: {$pending['slot_name']} ({$pending['start_time']} - {$pending['end_time']})\n"
            . "Price per Member: ₹{$pending['slot_price']}";

        $qrLink = 'https://quickchart.io/qr?text=' . urlencode($qrContent) . '&size=250&margin=5&format=png';

        log_message('debug', 'QR code link generated: ' . $qrLink);

        // Update QR code in booking
        $qrUpdated = $bookingModel->update($bookingId, ['qr_code' => $qrLink]);

        if (!$qrUpdated) {
            log_message('error', 'QR Code update failed for booking ID: ' . $bookingId);
        } else {
            log_message('debug', 'QR Code updated successfully.');
        }

        // Clear session
        $session->remove('pending_booking');

        return $this->response->setJSON([
            'success'      => true,
            'redirect_url' => base_url('tournaments/pass/' . $bookingId)
        ]);

    } catch (\Throwable $e) {
        log_message('error', 'Payment Verification Exception: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'An internal server error occurred.',
            'error'   => $e->getMessage() // Optional: remove in production
        ])->setStatusCode(500);
    }
}

    
// public function verifyPayment()
// {
//     $session = session();
//     $pending = $session->get('pending_booking');

//     // Check if pending booking exists
//     if (!$pending) {
//         return $this->response->setJSON([
//             'success' => false,
//             'message' => 'No pending booking found.'
//         ])->setStatusCode(400);
//     }

//     // Get JSON input and payment ID
//     $input = $this->request->getJSON(true);
//     $paymentId = $input['razorpay_payment_id'] ?? null;

//     if (!$paymentId) {
//         return $this->response->setJSON([
//             'success' => false,
//             'message' => 'Payment failed or invalid payment ID.'
//         ])->setStatusCode(400);
//     }

//     // Load models
//     $bookingModel = new EventBookingModel();
//     $tournamentModel = new TournamentModel();
//     $tournamentSlotModel = new TournamentSlotModel();

//     // Fetch tournament and slot data
//     $tournament = $tournamentModel->find($pending['tournament_id']);
//     $slot = $tournamentSlotModel->find($pending['slot_id']);

//     // Validate tournament and slot existence
//     if (!$tournament) {
//         return $this->response->setJSON([
//             'success' => false,
//             'message' => 'Tournament not found.'
//         ])->setStatusCode(404);
//     }

//     if (!$slot) {
//         return $this->response->setJSON([
//             'success' => false,
//             'message' => 'Slot not found.'
//         ])->setStatusCode(404);
//     }

//     // Prepare booking data (without QR code)
//     $bookingData = [
//         'user_id'             => session()->get('user_id'),
//         'tournament_id'       => $pending['tournament_id'],
//         'slot_id'             => $pending['slot_id'],
//         'members_count'       => $pending['members_count'],
//         'name'                => $pending['name'],
//         'email'               => $pending['email'],
//         'amount'              => $pending['total_amount'],
//         'razorpay_payment_id' => $paymentId,
//         'status'              => 'paid',
//         'created_at'          => date('Y-m-d H:i:s'),
//     ];

//     // Insert booking record
//     $bookingId = $bookingModel->insert($bookingData);

//     if (!$bookingId) {
//         return $this->response->setJSON([
//             'success' => false,
//             'message' => 'Failed to create booking.'
//         ])->setStatusCode(500);
//     }

//     // Update tournament booked slots safely
//     $currentBooked = (int)($tournament['booked_slots'] ?? 0);
//     $membersCount = (int)$pending['members_count'];

//     if ($membersCount > 0) {
//         $updated = $tournamentModel->update($pending['tournament_id'], [
//             'booked_slots' => $currentBooked + $membersCount
//         ]);
//         if (!$updated) {
//             log_message('error', 'Failed to update booked_slots for tournament ID: ' . $pending['tournament_id']);
//         }
//     } else {
//         log_message('error', 'Invalid members count: ' . $membersCount . ' for tournament ID: ' . $pending['tournament_id']);
//     }

//     // Generate QR code content
//     $qrContent = "Booking Confirmation\n"
//         . "Name: {$pending['name']}\n"
//         . "Email: {$pending['email']}\n"
//         . "Number of Passes: {$pending['members_count']}\n"
//         . "Event Name: {$tournament['title']}\n"
//         . "Event Date: {$pending['slot_date']}\n"
//         . "Slot: {$pending['slot_name']} ({$pending['start_time']} - {$pending['end_time']})\n"
//         . "Price per Member: ₹{$pending['slot_price']}";

//     $qrLink = 'https://quickchart.io/qr?text=' . urlencode($qrContent) . '&size=250&margin=5&format=png';

//     // Update booking with QR code
//     if (!empty($qrLink)) {
//         echo "sdf";die;
//         $updatedBooking = $bookingModel->update($bookingId, ['qr_code' => $qrLink]);
//         if (!$updatedBooking) {
//             echo "as";die;
//             log_message('error', 'Failed to update booking with QR code for booking ID: ' . $bookingId);
//         }
//     } else {
//         echo "pk";die;
//         log_message('error', 'Generated QR code link is empty for booking ID: ' . $bookingId);
//     }

//     // Clear pending booking session data
//     $session->remove('pending_booking');

//     // Return success with redirect URL
//     return $this->response->setJSON([
//         'success'      => true,
//         'redirect_url' => base_url('tournaments/pass/' . $bookingId)
//     ]);
// }


    public function bookingPass($bookingId)
    {
        $bookingModel    = new EventBookingModel();
        $tournamentModel = new \App\Models\TournamentModel();
        $slotModel       = new \App\Models\TournamentSlotModel();
    
        $booking = $bookingModel->find($bookingId);
    
        if (!$booking) {
            return redirect()->to('/tournaments')->with('error', 'Booking not found.');
        }
    
        // Fetch tournament details
        $tournament = $tournamentModel->find($booking['tournament_id']);
        $booking['image']  = $tournament['image'] ?? '';
        $booking['tournament_date']  = $tournament['tournament_date'] ?? '';
        $booking['tournament_title'] = $tournament['title'] ?? '';
    
        // Fetch slot details
        $slot = $slotModel->find($booking['slot_id']);
        if ($slot) {
            $booking['slot_name']  = $slot['slot_name'];
            $booking['pass_date']  = $slot['pass_date'];
            $booking['pass_price'] = $slot['pass_price'];
            $booking['start_time'] = $slot['start_time'];
            $booking['end_time']   = $slot['end_time'];
        } else {
            $booking['slot_name']  = '-';
            $booking['start_time'] = '-';
            $booking['end_time']   = '-';
        }
    
        // ✅ Referral code = user_id
        $referralCode = $booking['user_id'];
    
        // ✅ App download URL
        $appUrl = "https://play.google.com/store/apps/details?id=com.nahata_sports_app&pcampaignid=web_share";
    
        // Ensure QR code exists in public folder
        if (empty($booking['qr_code'])) {
            $qrPath = FCPATH . 'uploads/qr_codes/';
            if (!is_dir($qrPath)) mkdir($qrPath, 0755, true);
    
            $qrFileName = 'booking_'.$booking['id'].'.png';
            $qrFilePath = $qrPath.$qrFileName;
    
            // ✅ QR Content
            $qrData  = "🎟️ Your Event Pass\n";
            $qrData .= "Name: {$booking['name']}\n";
            $qrData .= "Tournament: {$booking['tournament_title']}\n";
            $qrData .= "Date: {$booking['tournament_date']}\n";
            $qrData .= "Slot: {$booking['slot_name']} ({$booking['start_time']} - {$booking['end_time']})\n";
            $qrData .= "Members: {$booking['members_count']}\n";
            $qrData .= "Referral Code: {$referralCode}\n";
            $qrData .= "Download App: {$appUrl}";
    
            $qrCode = new \Endroid\QrCode\QrCode($qrData);
            $qrCode->setSize(250);
            $qrCode->writeFile($qrFilePath);
    
            $qrPathDb = '/uploads/qr_codes/'.$qrFileName;
    
            $bookingModel->update($booking['id'], ['qr_code' => $qrPathDb]);
            $booking['qr_code'] = $qrPathDb;
        }
    
        // ✅ Pass referral and app link to view also
        $booking['referral_code'] = $referralCode;
        $booking['app_url'] = $appUrl;
    
        return view('user/booking_pass', ['booking' => $booking]);
    }

    
    public function confirm_old()
    {
        $request = $this->request;
    
        // Get JSON input
        $input = $request->getJSON(true);
    
        $userId       = $input['user_id'] ?? null;
        $tournamentId = $input['tournament_id'] ?? null;
        $slotId       = $input['slot_id'] ?? null;
        $name         = $input['name'] ?? null;
        $email        = $input['email'] ?? null;
        $membersCount = isset($input['members_count']) ? (int)$input['members_count'] : null;
    
        if (!$userId || !$tournamentId || !$slotId || !$name || !$email || !$membersCount) {
            return $this->response->setStatusCode(400)
                                  ->setJSON([
                                      'status' => 'error',
                                      'message' => 'All fields are required.'
                                  ]);
        }
    
        $bookingModel        = new EventBookingModel();
        $tournamentModel     = new TournamentModel();
        $tournamentSlotModel = new TournamentSlotModel();
    
        // Fetch tournament
        $tournament = $tournamentModel->find($tournamentId);
        if (!$tournament) {
            return $this->response->setStatusCode(404)
                                  ->setJSON([
                                      'status' => 'error',
                                      'message' => 'Tournament not found.'
                                  ]);
        }
    
        // Fetch slot
        $slot = $tournamentSlotModel->where('id', $slotId)
                                    ->where('tournament_id', $tournamentId)
                                    ->first();
        if (!$slot) {
            return $this->response->setStatusCode(404)
                                  ->setJSON([
                                      'status' => 'error',
                                      'message' => 'Invalid slot selected.'
                                  ]);
        }
    
        // ✅ Save booking
        $bookingId = $bookingModel->insert([
            'user_id'       => $userId,
            'tournament_id' => $tournamentId,
            'slot_id'       => $slotId,
            'members_count' => $membersCount,
            'name'          => $name,
            'email'         => $email,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    
        // ✅ Prepare QR content
        $qrContent = "Booking Confirmation\n";
        // $qrContent .= "Name: $name\n";
        // $qrContent .= "Email: $email\n";
        $qrContent .= "Event Name: {$tournament['title']}\n";
        $qrContent .= "Pass Type: {$slot['pass_type']}\n";
        $qrContent .= "Number of Passes: $membersCount\n";
        $qrContent .= "Slot: {$slot['slot_name']} ({$slot['start_time']} - {$slot['end_time']})\n";
        // $qrContent .= "Event Date: {$slot['pass_date']}";
        $qrContent .= "Event Date: {$slot['pass_date']}\n";
        $qrContent .= "Valid Till: ({$slot['start_time']} - {$slot['end_time']})";
    
        // ✅ Generate QR code URL
        $qrLink = 'https://quickchart.io/qr?text=' . urlencode($qrContent) . '&size=250&margin=5&format=png';
    
        // ✅ Update booking with QR code
        $bookingModel->update($bookingId, ['qr_code' => $qrLink]);
    
        return $this->response->setStatusCode(200)
                              ->setJSON([
                                  'status' => 'success',
                                  'message' => 'Booking confirmed!',
                                  'data' => [
                                      'booking_id' => $bookingId,
                                      'name' => $name,
                                      'email' => $email,
                                      'members_count' => $membersCount,
                                      'tournament' => $tournament['title'],
                                      'slot' => [
                                          'slot_name' => $slot['slot_name'],
                                          'pass_date' => $slot['pass_date'],
                                          'pass_price' => $slot['pass_price'],
                                          'pass_type' => $slot['pass_type'],
                                          'start_time' => $slot['start_time'],
                                          'end_time' => $slot['end_time']
                                      ],
                                      'qr_code' => $qrLink
                                  ]
                              ]);
    }
    
    public function confirm()
    {
        $request = $this->request;
    
        // Get JSON input
        $input = $request->getJSON(true);
    
        $userId       = $input['user_id'] ?? null;
        $tournamentId = $input['tournament_id'] ?? null;
        $slotId       = $input['slot_id'] ?? null;
        $name         = $input['name'] ?? null;
        $email        = $input['email'] ?? null;
        $membersCount = isset($input['members_count']) ? (int)$input['members_count'] : null;
    
        if (!$userId || !$tournamentId || !$slotId || !$name || !$email || !$membersCount) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'All fields are required.'
            ]);
        }
    
        $bookingModel        = new EventBookingModel();
        $tournamentModel     = new TournamentModel();
        $tournamentSlotModel = new TournamentSlotModel();
    
        // Validate tournament
        $tournament = $tournamentModel->find($tournamentId);
        if (!$tournament) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Tournament not found.'
            ]);
        }
    
        // Validate slot
        $slot = $tournamentSlotModel->where('id', $slotId)
                                    ->where('tournament_id', $tournamentId)
                                    ->first();
        if (!$slot) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Invalid slot selected.'
            ]);
        }
    
        // Save booking
        $bookingId = $bookingModel->insert([
            'user_id'       => $userId,
            'tournament_id' => $tournamentId,
            'slot_id'       => $slotId,
            'members_count' => $membersCount,
            'name'          => $name,
            'email'         => $email,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    
        // Prepare QR content
        $qrContent = "Booking Confirmation\n";
        $qrContent .= "Name: $name\n";
        $qrContent .= "Email: $email\n";
        $qrContent .= "Event Name: {$tournament['title']}\n";
        $qrContent .= "Pass Type: {$slot['pass_type']}\n";
        $qrContent .= "Number of Passes: $membersCount\n";
        $qrContent .= "Slot: {$slot['slot_name']} ({$slot['start_time']} - {$slot['end_time']})\n";
        $qrContent .= "Event Date: {$slot['pass_date']}\n";
        $qrContent .= "Valid Till: {$slot['start_time']} - {$slot['end_time']}\n";
        // $qrContent .= "Pass Link: //pass/{$bookingId}";
    
        // Generate QR URL
        $qrLink = 'https://quickchart.io/qr?text=' . urlencode($qrContent) . '&size=250&margin=5&format=png';
    
        // Update booking with QR code
        $bookingModel->update($bookingId, ['qr_code' => $qrLink]);
    
        return $this->response->setStatusCode(200)->setJSON([
            'status' => 'success',
            'message' => 'Booking confirmed!',
            'data' => [
                'booking_id' => $bookingId,
                'name' => $name,
                'email' => $email,
                'members_count' => $membersCount,
                'tournament' => $tournament['title'],
                'slot' => [
                    'slot_name'   => $slot['slot_name'],
                    'pass_date'   => $slot['pass_date'],
                    'pass_price'  => $slot['pass_price'],
                    'pass_type'   => $slot['pass_type'],
                    'start_time'  => $slot['start_time'],
                    'end_time'    => $slot['end_time']
                ],
                'qr_code' => $qrLink
            ]
        ]);
    }



    public function apiInitiateBooking($tournamentId)
    {
        $session = session();
        $userId = $session->get('user_id');
    
        // if (!$userId) {
        //     return $this->response->setJSON([
        //         'success' => false,
        //         'message' => 'Please login first.'
        //     ])->setStatusCode(401);
        // }
    
        $tournamentModel     = new TournamentModel();
        $tournamentSlotModel = new TournamentSlotModel();
    
        $tournament = $tournamentModel->find($tournamentId);
    
        if (!$tournament) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tournament not found.'
            ])->setStatusCode(404);
        }
    
        $input = $this->request->getJSON(true);
        $name  = $input['name'] ?? null;
        $email = $input['email'] ?? null;
        $slotId = $input['slot_id'] ?? null;
        $membersCount = (int)($input['members_count'] ?? 0);
    
        if (!$slotId || !$membersCount || !$name || !$email) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'All fields are required.'
            ])->setStatusCode(400);
        }
    
        // ✅ Fetch slot details
        $slot = $tournamentSlotModel->where('id', $slotId)
                                    ->where('tournament_id', $tournamentId)
                                    ->first();
    
        if (!$slot) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid slot selected.'
            ])->setStatusCode(404);
        }
    
        // ✅ Calculate total from slot pass_price
        $totalAmount = $slot['pass_price'] * $membersCount;
    
        $session->set('pending_booking', [
            'user_id' => $session->get('user_id') ?? 0,
            'tournament_id' => $tournamentId,
            'slot_id'       => $slotId,
            'members_count' => $membersCount,
            'name'          => $name,
            'email'         => $email,
            'total_amount'  => $totalAmount
        ]);
    
        return $this->response->setJSON([
            'success' => true,
            'pending_booking' => $session->get('pending_booking')
        ]);
    }
    
    /**
     * API: Verify Payment
     */
    // public function apiVerifyPayment()
    // {
    //     $session = session();
    //     $pending = $session->get('pending_booking');
    
    //     if (!$pending) {
    //         return $this->response->setJSON([
    //             'success' => false,
    //             'message' => 'No pending booking found.'
    //         ])->setStatusCode(400);
    //     }
    
    //     $input = $this->request->getJSON(true);
    //     $paymentId = $input['razorpay_payment_id'] ?? null;
    //     $userId    = $input['user_id'] ?? (session()->get('user_id') ?? 0);

    //     if (!$paymentId) {
    //         return $this->response->setJSON([
    //             'success' => false,
    //             'message' => 'Payment failed.'
    //         ])->setStatusCode(400);
    //     }
    
    //     $bookingModel        = new EventBookingModel();
    //     $tournamentModel     = new TournamentModel();
    //     $tournamentSlotModel = new TournamentSlotModel();
    
    //     $tournament = $tournamentModel->find($pending['tournament_id']);
    //     $slot       = $tournamentSlotModel->find($pending['slot_id']);
    
    //     // ✅ Insert booking
    //     $bookingId = $bookingModel->insert([
    //         // 'user_id'            => session()->get('user_id'),
    //         'user_id'            => $userId,
    //         'tournament_id'      => $pending['tournament_id'],
    //         'slot_id'            => $pending['slot_id'],
    //         'members_count'      => $pending['members_count'],
    //         'name'               => $pending['name'],
    //         'email'              => $pending['email'],
    //         'amount'             => $pending['total_amount'],
    //         'razorpay_payment_id'=> $paymentId,
    //         'status'             => 'paid',
    //         'created_at'         => date('Y-m-d H:i:s')
    //     ]);
    
    //     // ✅ Update booked slots (tournament table)
    //     // $tournamentModel->update($pending['tournament_id'], [
    //     //     'booked_slots' => $tournament['booked_slots'] + $pending['members_count']
    //     // ]);
    
    //     // ✅ Generate QR code with slot details
    //     $qrContent  = "Booking Confirmation\n";
    //     $qrContent .= "Name: {$pending['name']}\n";
    //     $qrContent .= "Email: {$pending['email']}\n";
    //     $qrContent .= "Members: {$pending['members_count']}\n";
    //     $qrContent .= "Tournament: {$tournament['title']}\n";
    //     $qrContent .= "Date: {$slot['pass_date']}\n";
    //     $qrContent .= "Slot: {$slot['slot_name']} ({$slot['start_time']} - {$slot['end_time']})\n";
    //     $qrContent .= "Price: ₹{$slot['pass_price']}";
    
    //     $qrLink = 'https://quickchart.io/qr?text=' . urlencode($qrContent) . '&size=250&margin=5&format=png';
    
    //     $bookingModel->update($bookingId, ['qr_code' => $qrLink]);
    
    //     $session->remove('pending_booking');
    
    //     return $this->response->setJSON([
    //         'success'    => true,
    //         'booking_id' => $bookingId,
    //         'user_id' => $userId,
    //         'qr_code'    => $qrLink,
    //         'message'    => 'Booking successful!'
    //     ]);
    // }
    
    public function apiVerifyPayment()
    {
        $session = session();
        $pending = $session->get('pending_booking');
    
        if (!$pending) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No pending booking found.'
            ])->setStatusCode(400);
        }
    
        $input = $this->request->getJSON(true);
        $paymentId = $input['razorpay_payment_id'] ?? null;
        $userId    = $input['user_id'] ?? (session()->get('user_id') ?? 0);
    
        if (!$paymentId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Payment failed.'
            ])->setStatusCode(400);
        }
    
        $bookingModel        = new EventBookingModel();
        $tournamentModel     = new TournamentModel();
        $tournamentSlotModel = new TournamentSlotModel();
    
        $tournament = $tournamentModel->find($pending['tournament_id']);
        $slot       = $tournamentSlotModel->find($pending['slot_id']);
    
        // ✅ Insert booking
        $bookingId = $bookingModel->insert([
            'user_id'            => $userId,
            'tournament_id'      => $pending['tournament_id'],
            'slot_id'            => $pending['slot_id'],
            'members_count'      => $pending['members_count'],
            'name'               => $pending['name'],
            'email'              => $pending['email'],
            'amount'             => $pending['total_amount'],
            'razorpay_payment_id'=> $paymentId,
            'status'             => 'paid',
            'created_at'         => date('Y-m-d H:i:s')
        ]);
    
        // ❌ Removed booked_slots and allowed_member update
    
        // ✅ Generate QR code with slot details
        $qrContent  = "Booking Confirmation\n";
        $qrContent .= "Name: {$pending['name']}\n";
        $qrContent .= "Email: {$pending['email']}\n";
        $qrContent .= "Number of Passes: {$pending['members_count']}\n";
        $qrContent .= "Event Name: {$tournament['title']}\n";
        $qrContent .= "Event Date: {$slot['pass_date']}\n";
        $qrContent .= "Slot: {$slot['slot_name']} ({$slot['start_time']} - {$slot['end_time']})\n";
        $qrContent .= "Price: ₹{$slot['pass_price']}";
    
        $qrLink = 'https://quickchart.io/qr?text=' . urlencode($qrContent) . '&size=250&margin=5&format=png';
    
        $bookingModel->update($bookingId, ['qr_code' => $qrLink]);
    
        $session->remove('pending_booking');
    
        return $this->response->setJSON([
            'success'    => true,
            'booking_id' => $bookingId,
            'user_id'    => $userId,
            'qr_code'    => $qrLink,
            'message'    => 'Booking successful!'
        ]);
    }

}