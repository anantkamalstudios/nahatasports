<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\StudentFeesModel;
use App\Models\CourtBookingModel;
use App\Models\GatePassModel;
use App\Models\SportModel;
use CodeIgniter\API\ResponseTrait;

class StudentParentController extends BaseController
{
    use ResponseTrait;
    protected $studentModel;
    protected $feeModel;
    protected $passModel;
    protected $session;
    protected $bookingModel;
    protected $sportModel;
    
    public function __construct()
    {
        $this->studentModel = new UserModel();
        $this->feeModel     = new StudentFeesModel();
        $this->sportModel     = new SportModel();
        $this->passModel    = new GatePassModel();
        $this->session      = session();
         $this->bookingModel = new CourtBookingModel();
        helper(['url', 'form', 'session']);
    }


     
    // API 
    public function student_dashboard()
    {
        $studentId = $this->request->getGet('student_id'); 

        if (!$studentId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Student ID is required',
                'data' => null
            ]);
        }

        // Fetch student
        $student = $this->studentModel->where('id', $studentId)
                                    ->where('role', 'user')
                                    ->first();

        if (!$student) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Student not found',
                'data' => null
            ]);
        }

        // Latest fee
        $latestFee = $this->feeModel->where('student_id', $studentId)
                                    ->orderBy('id', 'DESC')
                                    ->first();

        $isApproved = false;
        if ($latestFee && ($latestFee['admin_status'] ?? '') === 'approved') {
            $isApproved = true;
        }

        // Gate pass
        $gatePass = $this->passModel->where('student_id', $studentId)->first();

        // Coach
        $coachName = null;
        if ($latestFee && !empty($latestFee['coach_id'])) {
            $coach = $this->studentModel->find($latestFee['coach_id']);
            if ($coach) {
                $coachName = $coach['name'];
            }
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Student dashboard data fetched successfully',
            'data' => [
                'student'    => $student,
                'fee'        => $latestFee,
                'pass'       => $gatePass,
                'coach_name' => $coachName,
                'isApproved' => $isApproved
            ]
        ]);
    }
 
    /**
     * Dashboard for Student/Parent
     */
    public function index()
    {
        $studentId = $this->session->get('user_id');
        if (!$studentId) {
            return redirect()->to('/login'); 
        }
    
        // Fetch student from UserModel
        $student = $this->studentModel->where('id', $studentId)
                                   ->where('role', 'user')
                                   ->first();
        // print_r($student);die;
        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Student not found");
        }
    
        // Fetch latest fee
        $latestFee = $this->feeModel->where('student_id', $studentId)
                                    ->orderBy('id', 'DESC')
                                    ->first();
    
        // Determine if fee is approved
        $isApproved = false;
        if ($latestFee) {
            if (($latestFee['admin_status'] ?? '') === 'approved') {
                $isApproved = true;
            }   
        }
    
        // Fetch gate pass
        $gatePass = $this->passModel->where('student_id', $studentId)->first();
    
        // Fetch coach using coach_id from student_fees
        $coachName = null;
        if ($latestFee && !empty($latestFee['coach_id'])) {
            $coach = $this->studentModel->find($latestFee['coach_id']); 
            if ($coach) {
                $coachName = $coach['name']; 
            }
        }
    
    
        return view('admin/student_parents/index', [
            'student'     => $student,
            'fee'         => $latestFee,
            'pass'        => $gatePass,
            'coachName'   => $coachName,
            'isApproved'  => $isApproved 
        ]);
    }
    
    // public function index()
    // {
    //     $studentId = $this->session->get('user_id');
    //     if (!$studentId) {
    //         return redirect()->to('/login'); 
    //     }
    
    //     $student = $this->studentModel->where('id', $studentId)
    //                                   ->where('role', 'user')
    //                                   ->first();
    
    //     if (!$student) {
    //         throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Student not found");
    //     }
    
    //     // Fetch latest fee
    //     $latestFee = $this->feeModel->where('student_id', $studentId)
    //                                 ->orderBy('id', 'DESC')
    //                                 ->first();
    
    //         // Determine if fee is approved
    //         $isApproved = false;
    //         if ($latestFee) {
    //             // Approved if admin_status = approved
    //             if (($latestFee['admin_status'] ?? '') === 'approved') {
    //                 $isApproved = true;
    //             }   
    //         }
    
    //     // Fetch gate pass
    //     $gatePass = $this->passModel->where('student_id', $studentId)->first();
    
    //     // Fetch coach using coach_id from student_fees
    //     $coachName = null;
    //     if ($latestFee && !empty($latestFee['coach_id'])) {
    //         $coach = $this->studentModel->find($latestFee['coach_id']); 
    //         if ($coach) {
    //             $coachName = $coach['name']; 
    //         }
    //     }
    
    //     return view('admin/student_parents/index', [
    //         'student'     => $student,
    //         'fee'         => $latestFee,
    //         'pass'        => $gatePass,
    //         'coachName'   => $coachName,
    //         'isApproved'  => $isApproved 
    //     ]);
    // }

    /**
     * View Payment History
     */
    public function payments()
    {
        $studentId = $this->session->get('user_id');
    
        if (!$studentId) {
            return redirect()->to('/login');
        }
    
        // Fetch all payments for the student
        $payments = $this->feeModel->where('student_id', $studentId)
                                   ->orderBy('id', 'DESC')
                                   ->findAll();
                                //   print_r($payments);die;
    
        return view('admin/student_parents/payments', [
            'payments'   => $payments,
            'student_id' => $studentId
        ]);
    }
    
    public function paymentsAPI()
    {
        $studentId = $this->request->getGet('student_id'); 

        if (!$studentId) {
            return $this->failValidationError('student_id is required');
        }

        $payments = $this->feeModel
            ->where('student_id', $studentId)
            ->orderBy('id', 'DESC')
            ->findAll();

        return $this->respond([
            'status'     => true,
            'message'    => 'Payments fetched successfully',
            'student_id' => $studentId,
            'payments'   => $payments
        ]);
    }

    /**
     * Book Court Page
     */
    // public function bookCourt()
    // {
    //     $studentId = $this->session->get('user_id');

    //     if (!$studentId) {
    //         return redirect()->to('/login');
    //     }

    //     return view('admin/student_parents/book_court', [
    //         'student_id' => $studentId
    //     ]);
    // }
    
    /**
     * Show booking page
     */
    public function bookCourt()
    {
        $studentId = session()->get('user_id');
        if (!$studentId) return redirect()->to('/login');

        // Only these courts allowed
        $courts = [
            'Badminton Court 1',
            'Badminton Court 2',
            'Badminton Court 3',
            'Badminton Court 4',
            'Pickle Ball (Indoor)',
            'BasketBall Court',
            'Cricket Nets'
        ];

        return view('admin/student_parents/book_court', [
            'student_id' => $studentId,
            'courts'     => $courts
        ]);
    }
    /**
     * Handle booking submission
     */
    public function submit()
    {
        $studentId = session()->get('user_id');
        if (!$studentId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Login required'
            ])->setStatusCode(401);
        }
    
        $courtName = $this->request->getPost('court');
        $date      = $this->request->getPost('date');
        $time      = $this->request->getPost('time');
    
        if (!$courtName || !$date || !$time) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'All fields are required'
            ])->setStatusCode(400);
        }
    
        // Match court name to sport
        $sportName = null;
        if (str_contains($courtName, 'Badminton')) $sportName = 'Badminton';
        elseif (str_contains($courtName, 'BasketBall')) $sportName = 'Basket Ball';
        elseif (str_contains($courtName, 'Pickle Ball')) $sportName = 'Pickle Ball';
        elseif (str_contains($courtName, 'Cricket')) $sportName = 'Cricket';
    
        if (!$sportName) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'This sport is currently unavailable'
            ])->setStatusCode(400);
        }
    
        // Check allowed_member
        $sport = $this->sportModel->where('sport_name', $sportName)->first();
        if (!$sport || empty($sport['allowed_member']) || $sport['allowed_member'] == 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Booking for this sport is currently not available'
            ])->setStatusCode(403);
        }
    
        // Check if the court & slot is already booked
        $existingBooking = $this->bookingModel
            ->where('court_name', $courtName)
            ->where('booking_date', $date)
            ->where('slot_time', $time)
            ->first();
    
        if ($existingBooking) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'This court is already booked for the selected date and time'
            ])->setStatusCode(409);
        }
    
        $validUntil = date('Y-m-d', strtotime('+1 day', strtotime($date)));
    
        // QR Code payload
        $qrPayload = json_encode([
            'student_id' => (int)$studentId,
            'court'      => $courtName,
            'slot'       => $time,
            'valid_until'=> $validUntil
        ]);
    
        // Generate QR Code
        $qrUrl = 'https://quickchart.io/qr?text=' . urlencode($qrPayload) 
                 . '&size=300&format=png&dark=%23000000&light=%23FFFFFF';
    
        // Insert booking
        $bookingId = $this->bookingModel->insert([
            'student_id'   => $studentId,
            'court_name'   => $courtName,
            'slot_time'    => $time,
            'booking_date' => $date,
            'qr_code'      => $qrUrl,
            'valid_until'  => $validUntil,
            'created_at'   => date('Y-m-d H:i:s')
        ]);
    
        if ($bookingId) {
            $shareLink = "https://wa.me/?text=" . urlencode(
                "My court booking:\nCourt: $courtName\nTime: $time\nDate: $date\nQR Code: $qrUrl"
            );
    
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Court booked successfully',
                'pass' => [
                    'qr_code'    => $qrUrl,
                    'valid_until'=> $validUntil,
                    'share_link' => $shareLink
                ]
            ]);
        }
    
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Failed to book court'
        ])->setStatusCode(500);
    }
    
public function bookCourtAPI()
    {
        // Get JSON input
        $input = $this->request->getJSON(true);

        $studentId = $input['student_id'] ?? null;
        $courtName = $input['court'] ?? null;
        $date      = $input['date'] ?? null;
        $time      = $input['time'] ?? null;

        if (!$studentId || !$courtName || !$date || !$time) {
            return $this->respond([
                'status'  => false,
                'message' => 'student_id, court, date and time are required'
            ], 400);
        }

        // Allowed courts
        $courts = [
            'Badminton Court 1',
            'Badminton Court 2',
            'Badminton Court 3',
            'Badminton Court 4',
            'Pickle Ball (Indoor)',
            'BasketBall Court',
            'Cricket Nets'
        ];

        if (!in_array($courtName, $courts)) {
            return $this->respond([
                'status'  => false,
                'message' => 'Invalid court name'
            ], 400);
        }

        // Match sport
        $sportName = null;
        if (str_contains($courtName, 'Badminton')) $sportName = 'Badminton';
        elseif (str_contains($courtName, 'BasketBall')) $sportName = 'Basket Ball';
        elseif (str_contains($courtName, 'Pickle Ball')) $sportName = 'Pickle Ball';
        elseif (str_contains($courtName, 'Cricket')) $sportName = 'Cricket';

        $sport = $this->sportModel->where('sport_name', $sportName)->first();
        if (!$sport || empty($sport['allowed_member']) || $sport['allowed_member'] == 0) {
            return $this->respond([
                'status'  => false,
                'message' => 'Booking for this sport is currently not available'
            ], 403);
        }

        // Check slot availability
        $existingBooking = $this->bookingModel
            ->where('court_name', $courtName)
            ->where('booking_date', $date)
            ->where('slot_time', $time)
            ->first();

        if ($existingBooking) {
            return $this->respond([
                'status'  => false,
                'message' => 'This court is already booked for the selected date and time'
            ], 409);
        }

        $validUntil = date('Y-m-d', strtotime('+1 day', strtotime($date)));

        // QR payload
        $qrPayload = json_encode([
            'student_id' => (int)$studentId,
            'court'      => $courtName,
            'slot'       => $time,
            'valid_until'=> $validUntil
        ]);

        $qrUrl = 'https://quickchart.io/qr?text=' . urlencode($qrPayload) 
                 . '&size=300&format=png&dark=%23000000&light=%23FFFFFF';

        // Save booking
        $bookingId = $this->bookingModel->insert([
            'student_id'   => $studentId,
            'court_name'   => $courtName,
            'slot_time'    => $time,
            'booking_date' => $date,
            'qr_code'      => $qrUrl,
            'valid_until'  => $validUntil,
            'created_at'   => date('Y-m-d H:i:s')
        ]);

        if ($bookingId) {
            $shareLink = "https://wa.me/?text=" . urlencode(
                "My court booking:\nCourt: $courtName\nTime: $time\nDate: $date\nQR Code: $qrUrl"
            );

            return $this->respond([
                'status'  => true,
                'message' => 'Court booked successfully',
                'booking' => [
                    'court'       => $courtName,
                    'date'        => $date,
                    'time'        => $time,
                    'qr_code'     => $qrUrl,
                    'valid_until' => $validUntil,
                    'share_link'  => $shareLink
                ]
            ], 200);
        }

        return $this->respond([
            'status'  => false,
            'message' => 'Failed to book court'
        ], 500);
    }

}