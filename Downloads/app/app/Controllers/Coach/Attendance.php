<?php

namespace App\Controllers\Coach;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;
use App\Models\UserModel;
use App\Models\GatePassModel;

class Attendance extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $students = $userModel->where('role', 'user')
                              ->where('coach_id', session()->get('user_id'))
                              ->findAll();

        return view('coach/attendance_mark', ['students' => $students]);
    }

    public function save()
    {
        $attendanceModel = new AttendanceModel();
        $date = $this->request->getPost('attendance_date');
        $coachId = session()->get('user_id');

        $studentStatuses = $this->request->getPost('status'); 
        // $studentStatuses = [ student_id => status ]

        foreach ($studentStatuses as $studentId => $status) {
            // Check if already exists
            $existing = $attendanceModel->where('student_id', $studentId)
                                        ->where('attendance_date', $date)
                                        ->first();

            if ($existing) {
                $attendanceModel->update($existing['id'], [
                    'status' => $status
                ]);
            } else {
                $attendanceModel->insert([
                    'student_id' => $studentId,
                    'coach_id'   => $coachId,
                    'attendance_date' => $date,
                    'status' => $status
                ]);
            }
        }

        return redirect()->back()->with('success', 'Attendance saved successfully!');
    }
    
    
    /**
     * Show QR scanner page
     */
    public function scan_attendance()
    {
        return view('coach/scan_attendance');
    }

    /**
     * Process scanned QR code
     */
    public function scan_()
    {
        // Parse JSON from request
        $data = $this->request->getJSON();

        if (!$data || empty($data->student_id) || empty($data->valid_until)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid QR code data',
                'status'  => 'red'
            ]);
        }

        $studentId = $data->student_id;
        $qrCode = trim($data->qr_code ?? '');
        $gatePassModel = new GatePassModel();
        $attendanceModel = new AttendanceModel();

        // Validate gate pass (optional if using qr_code string)
        $gatePass = $gatePassModel
            ->where('student_id', $studentId)
            ->where('valid_until >=', date('Y-m-d'))
            ->first();

        if (!$gatePass) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid or expired QR code',
                'status'  => 'red'
            ]);
        }

        if (isset($gatePass['status']) && $gatePass['status'] !== 'active') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'QR code not active',
                'status'  => 'orange'
            ]);
        }

        $today = date('Y-m-d');
        $currentTime = date('H:i:s');

        // Check if attendance already marked
        $existing = $attendanceModel
            ->where('student_id', $studentId)
            ->where('attendance_date', $today)
            ->first();

        if ($existing) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Attendance already marked',
                'status'  => 'orange'
            ]);
        }

        // Insert attendance
        $attendanceModel->insert([
            'student_id'      => $studentId,
            'coach_id'        => session()->get('user_id'),
            'attendance_date' => $today,
            'attendance_time' => $currentTime,
            'status'          => 'Present'
        ]);

        return $this->response->setJSON([
            'success'         => true,
            'message'         => 'Attendance marked successfully',
            'status'          => 'green',
            'student_id'      => $studentId,
            'attendance_time' => $currentTime
        ]);
    }
    
public function scan()
{
    $data = $this->request->getJSON();

    // Validate input
    if (!$data || empty($data->student_id)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid QR code data',
            'status'  => 'red'
        ]);
    }

    $studentId = $data->student_id;

    $userModel       = new UserModel();
    $gatePassModel   = new GatePassModel();
    $attendanceModel = new AttendanceModel();

    // ----------------------------
    // 1. FETCH FULL STUDENT DETAILS
    // ----------------------------
    $student = $userModel->asArray()->find($studentId);

    if (!$student) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Student not found',
            'status'  => 'red'
        ]);
    }

    // ----------------------------
    // 2. FETCH FULL GATE PASS DETAILS
    // ----------------------------
    $gatePass = $gatePassModel->asArray()
        ->where('student_id', $studentId)
        ->where('valid_until >=', date('Y-m-d'))
        ->orderBy('id', 'DESC')
        ->first();

    if (!$gatePass) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid or expired gate pass',
            'status'  => 'red',
            'student' => $student
        ]);
    }

    if ($gatePass['status'] !== 'active') {
        return $this->response->setJSON([
            'success'   => false,
            'message'   => 'Gate pass not active',
            'status'    => 'orange',
            'student'   => $student,
            'gate_pass' => $gatePass
        ]);
    }

    // ----------------------------
    // 3. CHECK IF ATTENDANCE EXISTS
    // ----------------------------
    $today = date('Y-m-d');
    $currentTime = date('H:i:s');

    $existing = $attendanceModel->asArray()
        ->where('student_id', $studentId)
        ->where('attendance_date', $today)
        ->first();

    if ($existing) {
        return $this->response->setJSON([
            'success'   => false,
            'message'   => 'Attendance already marked',
            'status'    => 'orange',
            'student'   => $student,
            'gate_pass' => $gatePass,
            'attendance'=> $existing
        ]);
    }

    // ----------------------------
    // 4. INSERT NEW ATTENDANCE RECORD
    // ----------------------------
    $attendanceData = [
        'student_id'      => $studentId,
        'coach_id'        => session()->get('user_id'),
        'attendance_date' => $today,
        'attendance_time' => $currentTime,
        'status'          => 'Present'
    ];

    $attendanceModel->insert($attendanceData);

    // ----------------------------
    // 5. RETURN FULL RESPONSE
    // ----------------------------
    return $this->response->setJSON([
        'success'     => true,
        'message'     => 'Attendance marked successfully',
        'status'      => 'green',
        'student'     => $student,
        'gate_pass'   => $gatePass,
        'attendance'  => $attendanceData
    ]);
}



}
