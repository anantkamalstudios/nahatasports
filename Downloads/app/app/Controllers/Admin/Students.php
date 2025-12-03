<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\EnrollmentModel;
use App\Models\FeedbackModel;
use App\Models\SportModel;
use App\Models\BookingModel;
use App\Models\CoachModel;
use App\Models\EnrollcourseModel;


class Students extends BaseController
{
    /**
     * Show all students with their enrollments.
     */
    // public function students()
    // {
    //     $userModel = new UserModel();
    //     $enrollcourseModel = new EnrollcourseModel();
    
    //     // Get all students
    //     $students = $userModel->where('role', 'user')->findAll();
    
    //     // Get all enrollments from enrollcourse table
    //     $enrollments = $enrollcourseModel->findAll();
    
    //     // Organize enrollments by student/user_id
    //     $enrollmentsByUser = [];
    //     foreach ($enrollments as $enrollment) {
    //         $enrollmentsByUser[$enrollment['user_id']][] = $enrollment;
    //     }
        
    //     return view('admin/list', [
    //         'students' => $students,
    //         'enrollmentsByUser' => $enrollmentsByUser,
    //     ]);
    // }
    
    
    public function students()
    {
        $userModel = new \App\Models\UserModel();
        $enrollcourseModel = new \App\Models\EnrollcourseModel();
    
    
        $role = session()->get('role');
        $userId = session()->get('user_id');
    
        // Build query based on role
        $query = $userModel->where('role', 'user'); 
    
        if ($role === 'coach') {
            $query->where('coach_id', $userId);
        }
    
        // Fetch students with pagination
        $students = $query->orderBy('id', 'DESC')
                          ->paginate(10);
    
        $pager = $userModel->pager;
    
        // Get enrollments for displayed students
        $studentIds = array_column($students, 'id');
        $enrollmentsByUser = [];
    
        if (!empty($studentIds)) {
            $enrollments = $enrollcourseModel
                ->whereIn('user_id', $studentIds)
                ->findAll();
    
            foreach ($enrollments as $enrollment) {
                $enrollmentsByUser[$enrollment['user_id']][] = $enrollment;
            }
        }
    
        return view('admin/list', [
            'students' => $students,
            'enrollmentsByUser' => $enrollmentsByUser,
            'pager' => $pager
        ]);
    }


    /**
     * Show details for a single student.
     */
    public function details($id)
    {
        $userModel = new UserModel();
        $enrollcourseModel = new EnrollcourseModel();
        $feedbackModel = new FeedbackModel();
    
        $student = $userModel->find($id);
        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Student not found.');
        }
        $enrollments = $enrollcourseModel
            ->where('user_id', $id)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    
        // Get feedbacks for this student
        $feedbacks = $feedbackModel
            ->where('student_id', $id)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    
        return view('admin/details', [
            'student' => $student,
            'enrollments' => $enrollments,
            'feedbacks' => $feedbacks,
        ]);
    }


    /**
     * Show feedback form for a student.
     */
    public function feedback($id)
    {
        $userModel = new UserModel();
        $student = $userModel->find($id);

        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Student not found.');
        }

        return view('admin/feedback', [
            'student' => $student,
        ]);
    }

    /**
     * Submit feedback for a student.
     */
    public function submitFeedback($id)
    {
        $feedback = $this->request->getPost('feedback');
    
        if (empty($feedback)) {
            return redirect()->back()->with('error', 'Feedback cannot be empty.');
        }
    
        $session = session();
        $loggedInUserId = $session->get('user_id');
    
        if (!$loggedInUserId) {
            return redirect()->back()->with('error', 'You must be logged in.');
        }
    
        $feedbackModel = new FeedbackModel();
        $insertData = [
            'student_id' => $id,               // Who the feedback is about
            'session_id'    => $loggedInUserId,   // Who submitted it
            'feedback'   => $feedback,
            'created_at' => date('Y-m-d H:i:s'),
        ];
    
        // echo ('<pre>');
        // print_r($insertData);     
        // die; // Debugging line, remove in production
    
        $feedbackModel->insert($insertData);
    
        return redirect()->to(base_url('feedback/' . $id))
            ->with('success', 'Feedback submitted successfully!');
    }

    public function feedback_view()
    {
        $session = session();
        $userId = $session->get('user_id');
    
        if (!$userId) {
            return redirect()->to(base_url('login'))->with('error', 'Please log in.');
        }
    
        $userModel = new \App\Models\UserModel();
        $feedbackModel = new \App\Models\FeedbackModel();
    
        $student = $userModel->find($userId);
    
        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Student not found.');
        }
    
        $feedbacks = $feedbackModel
            ->where('student_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    
        // ✅ Simple loop: get user name for session_id
        foreach ($feedbacks as &$fb) {
            $userWhoSubmitted = $userModel->find($fb['session_id']); // session_id means user ID here
            $fb['user_name'] = $userWhoSubmitted ? $userWhoSubmitted['name'] : 'Unknown User';
        }
    
        // echo '<pre>';
        // print_r($feedbacks);
        // die;
    
        return view('admin/feedback_view', [
            'student' => $student,
            'feedbacks' => $feedbacks,
        ]);
    }


    public function sport_list()
    {
        $model = new SportModel();
        $data['sports'] = $model->findAll();
      
        return view('admin/sport_list' , $data);
    }
    
    public function booked_court_response()
    {
        // 1️⃣ Get session
        $session = session();
        $name = $session->get('name'); // Or use 'user_id' if you have it
    
        // 2️⃣ Load model
        $model = new BookingModel();
    
        // 3️⃣ Get only this user's bookings
        $data['bookings'] = $model->where('booked_by', $name)->findAll();
    
        // 4️⃣ Return the view with the filtered bookings
        return view('admin/booked_court_response', $data);
    }


    public function sportCoaches($sport_id)
    {
        $sportModel = new SportModel();
        $coachModel = new CoachModel();

        $sport = $sportModel->find($sport_id);

        if (!$sport) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Sport not found');
        }

        $coaches = $coachModel->where('sport_id', $sport_id)->findAll();

        $data = [
            'sport'   => $sport,
            'coaches' => $coaches,
        ];

        // print_r($data);
        // die;
      

        return view('admin/enrollsport', $data);
    }
    
    public function enrollCourse($coach_id)
    {
    $coachModel = new CoachModel();
    $enrollModel = new EnrollcourseModel();

    $coach = $coachModel->find($coach_id);
    if (!$coach) {
        throw new \CodeIgniter\Exceptions\PageNotFoundException('Coach not found');
    }

    $sportModel = new SportModel();
    $sport = $sportModel->find($coach['sport_id']);

    $session = session();
    $user_id = $session->get('user_id');
    $user_name = $session->get('name'); // ✅ use correct key

    $enrollModel->save([
        'user_id'    => $user_id,
        'user_name'  => $user_name,
        'coach_id'   => $coach_id,
        'coach_name' => $coach['name'],
        'sport_id'   => $coach['sport_id'],
        'sport_name' => $sport['sport_name'],
        'price'      => $coach['price'],
        'status'      => 'pending',
        'created_at' => date('Y-m-d H:i:s')
    ]);

    return redirect()->to('sport_list')->with('message', 'Enrolled successfully!');
}


    public function myEnrollments()
    {
        $session = session();
        $user_id = $session->get('user_id');
    
        $enrollModel = new \App\Models\EnrollcourseModel();
    
        $enrollments = $enrollModel->where('user_id', $user_id)->findAll();
    
        $data = [
            'enrollments' => $enrollments
        ];
    
        return view('user/enrollments', $data);
    }


    public function toggle_status($enroll_id)
    {
        $enrollcourseModel = new EnrollcourseModel();
    
        $status = $this->request->getPost('status');
    
        // Validate status
        $allowed = ['pending', 'approved', 'disapproved', 'completed'];
        if (!in_array($status, $allowed)) {
            return redirect()->back()->with('error', 'Invalid status value.');
        }
    
        // Update status
        $enrollcourseModel->update($enroll_id, ['status' => $status]);
    
        return redirect()->back()->with('message', 'Status updated successfully.');
    }


}