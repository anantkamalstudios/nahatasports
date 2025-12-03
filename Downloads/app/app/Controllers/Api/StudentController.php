<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;

// Models
use App\Models\UserModel;
use App\Models\EnrollcourseModel;
use App\Models\FeedbackModel;
use App\Models\SportModel;
use App\Models\CoachModel;
use App\Models\BookingModel;

class StudentController extends BaseController
{
    use ResponseTrait;

    /**
     * =================================================
     * 1. LIST ALL STUDENTS (WITH PAGINATION)
     * =================================================
     */
    public function index()
    {
        $userModel          = new UserModel();
        $enrollcourseModel  = new EnrollcourseModel();

        $sessionRole    = session()->get('role');
        $sessionUserId  = session()->get('user_id');

        $coachId = $this->request->getGet('coach_id');
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $limit   = (int) ($this->request->getGet('limit') ?? 10);

        $query = $userModel->where('role', 'user');

        if ($coachId) {
            $query->where('coach_id', $coachId);
        } elseif ($sessionRole === 'coach') {
            $query->where('coach_id', $sessionUserId);
        }

        $students = $query->orderBy('id', 'DESC')->paginate($limit, 'default', $page);
        $pager = $userModel->pager;

        // Collect enrollment data
        $studentIds = array_column($students, 'id');
        $enrollmentsByUser = [];

        if ($studentIds) {
            $allEnrollments = $enrollcourseModel
                ->whereIn('user_id', $studentIds)
                ->findAll();

            foreach ($allEnrollments as $en) {
                $enrollmentsByUser[$en['user_id']][] = $en;
            }
        }

        // Format response
        $formatted = [];
        foreach ($students as $student) {
            $formatted[] = [
                'id'          => $student['id'],
                'name'        => $student['name'] ?? '',
                'email'       => $student['email'] ?? '',
                'phone'       => $student['phone'] ?? '',
                'coach_id'    => $student['coach_id'] ?? null,
                'enrollments' => $enrollmentsByUser[$student['id']] ?? []
            ];
        }

        return $this->respond([
            'status'     => true,
            'message'    => 'Students fetched successfully',
            'data'       => $formatted,
            'pagination' => [
                'current_page'    => $pager->getCurrentPage(),
                'total_pages'     => $pager->getPageCount(),
                'per_page'        => $limit,
                'total_students'  => $pager->getTotal(),
            ]
        ]);
    }

    /**
     * =================================================
     * 2. GET STUDENT DETAILS FOR FEEDBACK
     * =================================================
     */
    // public function getFeedback($id)
    // {
    //     $user = (new UserModel())->find($id);

    //     if (!$user) {
    //         return $this->failNotFound('Student not found.');
    //     }

    //     return $this->respond([
    //         'status' => true,
    //         'data'   => $user
    //     ]);
    // }
    
    public function getFeedback($id)
    {
        $userModel  = new UserModel();
        $coachModel = new CoachModel();
    
        // Fetch user
        $user = $userModel->find($id);
    
        if (!$user) {
            return $this->failNotFound('Student not found.');
        }
    
        $coachName = null;
    
        // If student has a coach assigned
        if (!empty($user['coach_id'])) {
    
            // IMPORTANT: coach_id (users table) matches user_id (coaches table)
            $coach = $coachModel->where('user_id', $user['coach_id'])->first();
    
            if ($coach) {
                $coachName = $coach['name']; // coaches.name
            }
        }
    
        // Add coach_name to user data
        $user['coach_name'] = $coachName;
    
        return $this->respond([
            'status' => true,
            'data'   => $user
        ]);
    }

    /**
     * =================================================
     * 3. SUBMIT FEEDBACK
     * =================================================
     */
    public function submitFeedback__($id)
    {
        $json = $this->request->getJSON(true);

        if (!$json || empty($json['feedback'])) {
            return $this->failValidationErrors('Feedback cannot be empty.');
        }

        if (!session()->get('user_id')) {
            return $this->failUnauthorized('You must be logged in.');
        }

        $feedbackModel = new FeedbackModel();

        $data = [
            'student_id' => $id,
            'session_id' => session()->get('user_id'),
            'feedback'   => $json['feedback'],
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if (!$feedbackModel->insert($data)) {
            return $this->fail('Failed to save feedback.');
        }

        return $this->respondCreated([
            'status'  => true,
            'message' => 'Feedback submitted successfully!',
            'data'    => $data
        ]);
    }
    
    public function submitFeedback($id)
    {
        $json = $this->request->getJSON(true);
    
        if (!$json || empty($json['feedback'])) {
            return $this->failValidationErrors('Feedback cannot be empty.');
        }
    
        if (empty($json['user_id'])) {
            return $this->failValidationErrors('user_id is required.');
        }
    
        $feedbackModel = new FeedbackModel();
    
        $data = [
            'student_id' => $id,
            'session_id' => $json['user_id'], 
            'feedback'   => $json['feedback'],
            'created_at' => date('Y-m-d H:i:s'),
        ];
    
        if (!$feedbackModel->insert($data)) {
            return $this->fail('Failed to save feedback.');
        }
    
        return $this->respondCreated([
            'status'  => true,
            'message' => 'Feedback submitted successfully!',
            'data'    => $data
        ]);
    }

    /**
     * =================================================
     * 4. GET FULL STUDENT DETAILS (ENROLLMENTS + FEEDBACK)
     * =================================================
     */
    public function details($id)
    {
        $userModel          = new UserModel();
        $enrollcourseModel  = new EnrollcourseModel();
        $feedbackModel      = new FeedbackModel();

        if (!$id) {
            return $this->failValidationErrors('Student ID is required.');
        }

        $student = $userModel->find($id);

        if (!$student) {
            return $this->failNotFound('Student not found.');
        }

        return $this->respond([
            'status'      => true,
            'message'     => 'Student details fetched successfully',
            'student'     => $student,
            'enrollments' => $enrollcourseModel->where('user_id', $id)->orderBy('created_at', 'DESC')->findAll(),
            'feedbacks'   => $feedbackModel->where('student_id', $id)->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    /**
     * =================================================
     * 5. UPDATE ENROLLMENT STATUS
     * =================================================
     */
    public function toggle_status($enroll_id)
    {
        $model  = new EnrollcourseModel();
        $status = $this->request->getPost('status');

        if (!$this->request->is('post')) {
            return $this->fail('Only POST method allowed.');
        }

        $allowed = ['pending', 'approved', 'disapproved', 'completed'];

        if (!in_array($status, $allowed)) {
            return $this->failValidationErrors('Invalid status value.');
        }

        if (!$model->find($enroll_id)) {
            return $this->failNotFound('Enrollment record not found.');
        }

        $model->update($enroll_id, ['status' => $status]);

        return $this->respond([
            'status'  => true,
            'message' => 'Status updated successfully.',
            'data'    => [
                'enroll_id'  => $enroll_id,
                'new_status' => $status
            ]
        ]);
    }

    /**
     * =================================================
     * 6. LIST SPORTS
     * =================================================
     */
    public function sport_list()
    {
        return $this->respond([
            'status' => true,
            'data'   => (new SportModel())->findAll()
        ]);
    }

    /**
     * =================================================
     * 7. USER'S BOOKED COURTS
     * =================================================
     */
    public function booked_court_response()
    {
        $userName = $this->request->getGet('user_name');

        if (!$userName) {
            return $this->failValidationErrors('user_name is required.');
        }

        $bookings = (new BookingModel())->where('booked_by', $userName)->findAll();

        return $this->respond([
            'status' => true,
            'data'   => $bookings
        ]);
    }

    /**
     * =================================================
     * 8. LIST COACHES FOR A SPORT
     * =================================================
     */
    public function sportCoaches($sport_id)
    {
        $sportModel  = new SportModel();
        $coachModel  = new CoachModel();

        $sport = $sportModel->find($sport_id);

        if (!$sport) {
            return $this->failNotFound('Sport not found.');
        }

        return $this->respond([
            'status'  => true,
            'sport'   => $sport,
            'coaches' => $coachModel->where('sport_id', $sport_id)->findAll()
        ]);
    }

    /**
     * =================================================
     * 9. ENROLL INTO COURSE
     * =================================================
     */
    public function enrollCourse($coach_id)
    {
        $coachModel  = new CoachModel();
        $sportModel  = new SportModel();
        $enrollModel = new EnrollcourseModel();

        $coach = $coachModel->find($coach_id);

        if (!$coach) {
            return $this->failNotFound('Coach not found.');
        }

        $sport = $sportModel->find($coach['sport_id']);

        $user_id   = $this->request->getPost('user_id');
        $user_name = $this->request->getPost('user_name');

        if (!$user_id || !$user_name) {
            return $this->failValidationErrors('user_id and user_name are required.');
        }

        $enrollModel->insert([
            'user_id'    => $user_id,
            'user_name'  => $user_name,
            'coach_id'   => $coach_id,
            'coach_name' => $coach['name'],
            'sport_id'   => $coach['sport_id'],
            'sport_name' => $sport['sport_name'],
            'price'      => $coach['price'],
            'status'     => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $this->respond([
            'status'  => true,
            'message' => 'Enrolled successfully!'
        ]);
    }

    /**
     * =================================================
     * 10. USER ENROLLMENT LIST
     * =================================================
     */
    public function myEnrollments()
    {
        $user_id = $this->request->getGet('user_id');

        if (!$user_id) {
            return $this->failValidationErrors('user_id is required.');
        }

        return $this->respond([
            'status' => true,
            'data'   => (new EnrollcourseModel())->where('user_id', $user_id)->findAll()
        ]);
    }
}
