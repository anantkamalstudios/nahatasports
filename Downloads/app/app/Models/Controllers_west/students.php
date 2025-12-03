<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\EnrollmentModel;

class Students extends BaseController
{
   public function students()
{
    $userModel = new UserModel();
    $enrollmentModel = new EnrollmentModel();

    // Get all students
    $students = $userModel->where('role', 'student')->findAll();

    // Get enrollments grouped by user
    $enrollments = $enrollmentModel
        ->select('enrollments.*, coaches.name as coach_name, sports.sport_name')
        ->join('coaches', 'coaches.id = enrollments.coach_id')
        ->join('sports', 'sports.id = coaches.sport_id')
        ->findAll();

    // Organize enrollments by user_id
    $enrollmentsByUser = [];
    foreach ($enrollments as $enrollment) {
        $enrollmentsByUser[$enrollment['user_id']][] = $enrollment;
    }

    // Pass both students and their enrollments to the view
    return view('students/list', [
        'students' => $students,
        'enrollmentsByUser' => $enrollmentsByUser
    ]);
}

public function details($id)
{
    $userModel = new UserModel();
    $enrollmentModel = new EnrollmentModel();
    $feedbackModel = new \App\Models\FeedbackModel();

    // Get student info
    $student = $userModel->find($id);
    if (!$student) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Student not found.');
    }

    // Get enrollments for this student
    $enrollments = $enrollmentModel
        ->select('enrollments.*, coaches.name as coach_name, sports.sport_name')
        ->join('coaches', 'coaches.id = enrollments.coach_id')
        ->join('sports', 'sports.id = coaches.sport_id')
        ->where('enrollments.user_id', $id)
        ->findAll();

    // Get feedbacks for this student
    $feedbacks = $feedbackModel->where('student_id', $id)->orderBy('created_at', 'DESC')->findAll();

    return view('students/details', [
        'student' => $student,
        'enrollments' => $enrollments,
        'feedbacks' => $feedbacks
    ]);
}




public function feedback($id)
{
    $userModel = new UserModel();
    $student = $userModel->find($id);

    if (!$student) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Student not found');
    }

    return view('students/feedback', ['student' => $student]);
}

public function submitFeedback($id)
{
    $feedback = $this->request->getPost('feedback');

    $feedbackModel = new \App\Models\FeedbackModel();
    $feedbackModel->insert([
        'student_id' => $id,
        'feedback'   => $feedback
    ]);

    return redirect()->to(base_url('students/feedback/' . $id))->with('message', 'Feedback submitted!');
}



}