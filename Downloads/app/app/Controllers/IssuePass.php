<?php

namespace App\Controllers;

use App\Models\EventBookingModel;
use App\Models\TournamentModel;
use App\Models\TournamentSlotModel;

class IssuePass extends BaseController
{
    public function index()
    {
        $tournamentModel = new TournamentModel();
        $tournaments = $tournamentModel->findAll();

        $bookingModel = new EventBookingModel();
        $bookings = $bookingModel->select('eventbookings.*, tournament.title as event_name, tournament_slots.slot_name')
            ->join('tournament', 'tournament.id = eventbookings.tournament_id')
            ->join('tournament_slots', 'tournament_slots.id = eventbookings.slot_id')
            ->orderBy('eventbookings.created_at', 'DESC')
            ->findAll();

        return view('admin/issue_pass', [
            'tournaments' => $tournaments,
            'bookings'    => $bookings
        ]);
    }

    public function slots($tournamentId)
    {
        $slotModel = new TournamentSlotModel();
        return $this->response->setJSON($slotModel->where('tournament_id', $tournamentId)->findAll());
    }

// public function create()
// {
//     $tournamentId = $this->request->getPost('tournament_id');
//     $slotId       = $this->request->getPost('slot_id');
//     $name         = $this->request->getPost('name');
//     $email        = $this->request->getPost('email');
//     $members      = $this->request->getPost('members_count');
    
//     // Load models
//     $tournamentModel = new \App\Models\TournamentModel();
//     $slotModel       = new \App\Models\TournamentSlotModel();
//     $eventBookingModel = new EventBookingModel();

//     // Fetch tournament and slot details
//     $tournament = $tournamentModel->find($tournamentId);
//     $slot       = $slotModel->find($slotId);

//     $eventName  = $tournament ? $tournament['title'] : 'Unknown Event';
//     $slotName   = $slot ? $slot['slot_name'] . ' (' . $slot['pass_type'] . ' ' . $slot['start_time'] . ' - ' . $slot['end_time'] . ')' : 'Unknown Slot';

//     // Generate QR data
//     $qrData = "Event: {$eventName}\nSlot: {$slotName}\nName: {$name}\nEmail: {$email}\nNumber of Passes: {$members}";
//     $qrUrl  = "https://quickchart.io/qr?text=" . urlencode($qrData);
//     // print_r($qrUrl);die;
//     // Save booking
//     $eventBookingModel->insert([
//         'tournament_id' => $tournamentId,
//         'slot_id'       => $slotId,
//         'name'          => $name,
//         'email'         => $email,
//         'members_count' => $members,
//         'qr_code'       => $qrUrl,
//         'booking_type'  => 'counter'
//     ]);

//     return redirect()->to('issue_pass')->with('success', 'Pass issued successfully');
// }


// public function create()
// {
//     // Get input from POST request
//     $tournamentId = $this->request->getPost('tournament_id');
//     $slotId       = $this->request->getPost('slot_id');
//     $name         = $this->request->getPost('name');
//     $email        = $this->request->getPost('email');
//     $members      = $this->request->getPost('members_count');

//     // Validate required fields
//     if (!$tournamentId || !$slotId || !$name || !$email || !$members) {
//         return redirect()->back()->with('error', 'All fields are required.');
//     }

//     // Load models
//     $tournamentModel    = new \App\Models\TournamentModel();
//     $slotModel          = new \App\Models\TournamentSlotModel();
//     $eventBookingModel  = new \App\Models\EventBookingModel(); // Assuming you missed the namespace here

//     // Fetch tournament and slot details
//     $tournament = $tournamentModel->find($tournamentId);
//     $slot       = $slotModel->find($slotId);

//     if (!$tournament || !$slot) {
//         return redirect()->back()->with('error', 'Invalid tournament or slot selected.');
//     }

//     // Construct event and slot names
//     $eventName = $tournament['title'];
//     $slotName  = $slot['slot_name'] . ' (' . $slot['pass_type'] . ' ' . $slot['start_time'] . ' - ' . $slot['end_time'] . ')';

//     // Generate QR data
//     $qrData = "Event: {$eventName}\n"
//             . "Slot: {$slotName}\n"
//             . "Name: {$name}\n"
//             . "Email: {$email}\n"
//             . "Number of Passes: {$members}\n"
//             . "Pass Type: {$slot['pass_type']}\n"
//             . "Valid Till: {$slot['start_time']} - {$slot['end_time']}";

//     $qrUrl = "https://quickchart.io/qr?text=" . urlencode($qrData);

//     // Save booking to database
//     $eventBookingModel->insert([
//         'tournament_id' => $tournamentId,
//         'slot_id'       => $slotId,
//         'name'          => $name,
//         'email'         => $email,
//         'members_count' => $members,
//         'qr_code'       => $qrUrl,
//         'booking_type'  => 'counter'
//     ]);

//     // Redirect with success message
//     return redirect()->to('issue_pass')->with('success', 'Pass issued successfully.');
// }

public function create()
{
    $tournamentId = $this->request->getPost('tournament_id');
    $slotId       = $this->request->getPost('slot_id');
    $name         = $this->request->getPost('name');
    $email        = $this->request->getPost('email');
    $members      = $this->request->getPost('members_count');

    if (!$tournamentId || !$slotId || !$name || !$email || !$members) {
        return redirect()->back()->with('error', 'All fields are required.');
    }

    $tournamentModel    = new \App\Models\TournamentModel();
    $slotModel          = new \App\Models\TournamentSlotModel();
    $eventBookingModel  = new \App\Models\EventBookingModel();

    $tournament = $tournamentModel->find($tournamentId);
    $slot       = $slotModel->find($slotId);

    if (!$tournament || !$slot) {
        return redirect()->back()->with('error', 'Invalid tournament or slot selected.');
    }

    $eventName = $tournament['title'];
    $slotName  = $slot['slot_name'] . ' (' . $slot['pass_type'] . ' ' . $slot['start_time'] . ' - ' . $slot['end_time'] . ')';

    // Full QR Data
    $qrData = "Event: {$eventName}\n"
            . "Slot: {$slotName}\n"
            . "Name: {$name}\n"
            . "Email: {$email}\n"
            . "Number of Passes: {$members}\n"
            . "Pass Type: {$slot['pass_type']}\n"
            . "Valid Till: {$slot['start_time']} - {$slot['end_time']}";

    $qrUrl = "https://quickchart.io/qr?text=" . urlencode($qrData);

    $eventBookingModel->insert([
        'tournament_id' => $tournamentId,
        'slot_id'       => $slotId,
        'name'          => $name,
        'email'         => $email,
        'members_count' => $members,
        'qr_code'       => $qrUrl,
        'booking_type'  => 'counter'
    ]);

    return redirect()->to('issue_pass')->with('success', 'Pass issued successfully.');
}

}
