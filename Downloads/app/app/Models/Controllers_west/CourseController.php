<?php

namespace App\Controllers;

use App\Models\EnrollmentModel;

class CourseController extends BaseController
{
    public function bookCourse($coach_id)
    {
        $session = session();
        
        if (!$session->has('user_id')) {

            return redirect()->to('login')->with('error', 'Please login to book a course.');
        }

        $user_id = $session->get('user_id');

        $enrollmentModel = new EnrollmentModel();

        $existing = $enrollmentModel->where('user_id', $user_id)
                                    ->where('coach_id', $coach_id)
                                    ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You have already booked this course.');
        }

        $enrollmentModel->insert([
            'user_id' => $user_id,
            'coach_id' => $coach_id,
            'status' => 'pending',
            'enrolled_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Course booked successfully!');
    }
}