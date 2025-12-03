<?php

namespace App\Controllers\Student;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;

class Attendance extends BaseController
{
    public function calendar()
    {
        $attendanceModel = new AttendanceModel();
        $studentId = session()->get('user_id');

        $records = $attendanceModel->where('student_id', $studentId)
                                   ->orderBy('attendance_date', 'ASC')
                                   ->findAll();

        $attendance = [];
        foreach ($records as $record) {
            $attendance[$record['attendance_date']] = $record['status'];
        }

        return view('student/attendance_calendar', [
            'attendance' => $attendance
        ]);
    }
    
     /**
     * 📲 API: Get attendance data for a student (JSON)
     * GET /api/student/attendance?student_id=123
     */
    public function apicalendar()
    {
        $attendanceModel = new AttendanceModel();

        // Allow either session or API param
        $studentId = $this->request->getGet('student_id') ?? session()->get('user_id');

        if (!$studentId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Student ID is required.'
            ]);
        }

        $records = $attendanceModel->where('student_id', $studentId)
                                   ->orderBy('attendance_date', 'ASC')
                                   ->findAll();

        if (empty($records)) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'No attendance records found.',
                'data' => []
            ]);
        }

        // Format attendance data
        $attendance = [];
        foreach ($records as $record) {
            $attendance[] = [
                'date' => $record['attendance_date'],
                'status' => $record['status'],
                'time' => $record['attendance_time'] ?? null,
                'coach_id' => $record['coach_id'] ?? null
            ];
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Attendance records fetched successfully.',
            'total_records' => count($attendance),
            'data' => $attendance
        ]);
    }
}
