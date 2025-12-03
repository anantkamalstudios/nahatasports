<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\AttendanceModel;
use App\Models\GatePassModel;

class AttendanceController extends BaseController
{
    /**
     * Get list of students assigned to a coach
     * GET /api/attendance/students?coach_id=#
     */
    public function students()
    {
        $userModel = new UserModel();

        $coachId = $this->request->getGet('coach_id') ?? session()->get('user_id');
        if (!$coachId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Coach ID is required.'
            ]);
        }

        $students = $userModel->where('role', 'user')
                              ->where('coach_id', $coachId)
                              ->findAll();

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Students fetched successfully.',
            'data' => $students
        ]);
    }

    /**
     * Save attendance manually for multiple students
     * POST /api/attendance/save
     * Body: {
     *   "attendance_date": "2025-11-11",
     *   "coach_id": 3,
     *   "status": { "1": "Present", "2": "Absent" }
     * }
     */
    public function save()
    {
        $attendanceModel = new AttendanceModel();
        $data = $this->request->getJSON(true);

        $date = $data['attendance_date'] ?? date('Y-m-d');
        $coachId = $data['coach_id'] ?? session()->get('user_id');
        $studentStatuses = $data['status'] ?? [];

        if (!$coachId || empty($studentStatuses)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Coach ID and student statuses are required.'
            ]);
        }

        foreach ($studentStatuses as $studentId => $status) {
            $existing = $attendanceModel->where('student_id', $studentId)
                                        ->where('attendance_date', $date)
                                        ->first();

            if ($existing) {
                $attendanceModel->update($existing['id'], ['status' => $status]);
            } else {
                $attendanceModel->insert([
                    'student_id'      => $studentId,
                    'coach_id'        => $coachId,
                    'attendance_date' => $date,
                    'status'          => $status
                ]);
            }
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Attendance saved successfully.'
        ]);
    }

    public function scan()
{
    $data = $this->request->getJSON(true);

    if (empty($data['student_id']) || empty($data['valid_until'])) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid QR code data',
            'status'  => 'red'
        ]);
    }

    // Get coach_id from request
    $coachId = $data['coach_id'] ?? null;
    if (!$coachId) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Coach ID is required',
            'status'  => 'red'
        ]);
    }

    $studentId = $data['student_id'];

    $gatePassModel   = new GatePassModel();
    $attendanceModel = new AttendanceModel();
    $userModel       = new UserModel();

    // ------------------------------------------
    // 1. FETCH FULL STUDENT DETAILS
    // ------------------------------------------
    $student = $userModel->asArray()->find($studentId);

    if (!$student) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Student not found',
            'status'  => 'red'
        ]);
    }

    // ------------------------------------------
    // 2. FETCH FULL GATE PASS DETAILS
    // ------------------------------------------
    $gatePass = $gatePassModel->asArray()
        ->where('student_id', $studentId)
        ->where('valid_until >=', date('Y-m-d'))
        ->orderBy('id', 'DESC')
        ->first();

    if (!$gatePass) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid or expired QR code',
            'status'  => 'red',
            'student' => $student
        ]);
    }

    if ($gatePass['status'] !== 'active') {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'QR code not active',
            'status'  => 'orange',
            'student' => $student,
            'gate_pass' => $gatePass
        ]);
    }

    // ------------------------------------------
    // 3. CHECK IF ALREADY MARKED TODAY
    // ------------------------------------------
    $today       = date('Y-m-d');
    $currentTime = date('H:i:s');

    $existing = $attendanceModel->asArray()
        ->where('student_id', $studentId)
        ->where('attendance_date', $today)
        ->first();

    if ($existing) {
        return $this->response->setJSON([
            'success'    => false,
            'message'    => 'Attendance already marked',
            'status'     => 'orange',
            'student'    => $student,
            'gate_pass'  => $gatePass,
            'attendance' => $existing
        ]);
    }

    // ------------------------------------------
    // 4. INSERT ATTENDANCE
    // ------------------------------------------
    $attendanceData = [
        'student_id'      => $studentId,
        'coach_id'        => $coachId,
        'attendance_date' => $today,
        'attendance_time' => $currentTime,
        'status'          => 'Present'
    ];

    $attendanceModel->insert($attendanceData);

    // ------------------------------------------
    // 5. RETURN FULL DETAILS
    // ------------------------------------------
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
