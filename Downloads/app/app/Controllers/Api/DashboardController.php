<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use Config\Database;
use App\Models\CoachModel;
use App\Models\EnquiryModel;
use App\Models\UserModel;


class DashboardController extends BaseController
{
    use ResponseTrait;

    protected $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }


    public function index()
    {
        $json = $this->request->getJSON();

        if (!$json || !isset($json->user_id)) {
            return $this->fail("Missing parameter: user_id");
        }

        $userId = $json->user_id;

        // Fetch user & role
        $user = $this->db->query("SELECT id, role FROM users WHERE id = ?", [$userId])->getRow();

        if (!$user) {
            return $this->failNotFound("User not found");
        }

        $role = $user->role;


        // =====================================================
        // SUPER ADMIN DASHBOARD
        // =====================================================
        if ($role === "superAdmin") {

            $data = [
                "total_students" => $this->db->query("SELECT COUNT(*) AS total FROM users WHERE role='user'")->getRow()->total,
                "total_coaches"  => $this->db->query("SELECT COUNT(*) AS total FROM coaches")->getRow()->total,
                "total_contacts" => $this->db->query("SELECT COUNT(*) AS total FROM contacts")->getRow()->total,
                "total_enquiries" => $this->db->query("
                    SELECT COUNT(enquiries.id) AS total
                    FROM enquiries
                    INNER JOIN coaches ON coaches.id = enquiries.coach_id
                    INNER JOIN users ON users.id = enquiries.user_id
                ")->getRow()->total,
                "payments" => $this->db->query("
                    SELECT 
                        COALESCE(SUM(online_paid),0) AS online,
                        COALESCE(SUM(cash_pending),0) AS cash
                    FROM book_curt
                ")->getRow()
            ];

            return $this->respond($data);
        }



        // =====================================================
        // ADMIN DASHBOARD
        // =====================================================
        if ($role === "admin") {

            $data = [
                "total_students" => $this->db->query("SELECT COUNT(*) AS total FROM users WHERE role='user'")->getRow()->total,
                "total_coaches"  => $this->db->query("SELECT COUNT(*) AS total FROM coaches")->getRow()->total,
                "total_contacts" => $this->db->query("SELECT COUNT(*) AS total FROM contacts")->getRow()->total,
                "total_enquiries" => $this->db->query("
                    SELECT COUNT(enquiries.id) AS total
                    FROM enquiries
                    INNER JOIN coaches ON coaches.id = enquiries.coach_id
                    INNERJOIN users ON users.id = enquiries.user_id
                ")->getRow()->total
            ];

            return $this->respond($data);
        }



        // =====================================================
        // COACH DASHBOARD
        // =====================================================
        if ($role === "coach") {

            // Fees summary
            $fees = $this->db->query("
                SELECT 
                    COALESCE(SUM(CASE WHEN status='paid' THEN amount END),0) AS paid,
                    COALESCE(SUM(CASE WHEN status='unpaid' THEN amount END),0) AS pending
                FROM student_fees
                WHERE coach_id = ?
            ", [$userId])->getRow();

            // Admin status
            $status = $this->db->query("
                SELECT admin_status, COUNT(*) AS total
                FROM student_fees
                WHERE coach_id = ?
                GROUP BY admin_status
            ", [$userId])->getResult();

            $adminCounts = [
                "approved" => 0,
                "pending"  => 0,
                "rejected" => 0
            ];

            foreach ($status as $row) {
                $adminCounts[$row->admin_status] = $row->total;
            }

            $data = [
                "students_under_coach" => $this->db->query("
                    SELECT COUNT(*) AS total FROM enquiries WHERE coach_id = ?
                ", [$userId])->getRow()->total,

                "fees" => [
                    "paid"    => $fees->paid,
                    "pending" => $fees->pending,
                ],

                "pending_fee_count" => $this->db->query("
                    SELECT COUNT(*) AS total
                    FROM student_fees
                    WHERE coach_id = ? AND status='unpaid'
                ", [$userId])->getRow()->total,

                "admin_status" => $adminCounts
            ];

            return $this->respond($data);
        }



        // =====================================================
        // USER DASHBOARD
        // =====================================================
        if ($role === "user") {

            // Fees
            $fees = $this->db->query("
                SELECT 
                    COALESCE(SUM(CASE WHEN status='paid' THEN amount END),0) AS paid,
                    COALESCE(SUM(CASE WHEN status='unpaid' THEN amount END),0) AS pending
                FROM student_fees
                WHERE student_id = ?
            ", [$userId])->getRow();

            // Admin status
            $status = $this->db->query("
                SELECT admin_status, COUNT(*) AS total
                FROM student_fees
                WHERE student_id = ?
                GROUP BY admin_status
            ", [$userId])->getResult();

            $adminCounts = [
                "approved" => 0,
                "pending"  => 0,
                "rejected" => 0
            ];

            foreach ($status as $row) {
                $adminCounts[$row->admin_status] = $row->total;
            }

            $data = [
                "my_enquiries" => $this->db->query("
                    SELECT COUNT(*) AS total FROM enquiries WHERE user_id = ?
                ", [$userId])->getRow()->total,

                "fees" => [
                    "paid"    => $fees->paid,
                    "pending" => $fees->pending,
                ],

                "admin_status" => $adminCounts
            ];

            return $this->respond($data);
        }



        return $this->fail("Invalid role");
    }
    
    public function coaching_enquiry()
    {
        $userId = $this->request->getGet('user_id');

        if (!$userId) {
            return $this->failValidationErrors('user_id is required');
        }

        $userModel = new UserModel();
        $coachModel = new CoachModel();
        $enquiryModel = new EnquiryModel();

        // Get user & role
        $user = $userModel->find($userId);
        if (!$user) {
            return $this->failNotFound('User not found');
        }

        $role = $user['role'];

        // Build base query
        $enquiryModel = $enquiryModel
            ->select('
                enquiries.*, 
                coaches.name as coach_name,
                sports.sport_name,
                users.name as user_name,
                users.email as user_email,
                users.phone as user_contact
            ')
            ->join('coaches', 'coaches.id = enquiries.coach_id')
            ->join('sports', 'sports.id = coaches.sport_id')
            ->join('users', 'users.id = enquiries.user_id');

        // Role based filter
        if ($role === 'coach') {
            $coach = $coachModel->where('name', $user['name'])->first();

            if (!$coach) {
                return $this->respond(['enquiries' => []]);
            }

            $enquiryModel = $enquiryModel->where('enquiries.coach_id', $coach['id']);
        }

        if ($role === 'user') {
            $enquiryModel = $enquiryModel->where('enquiries.user_id', $userId);
        }

        // Get data
        $enquiries = $enquiryModel->orderBy('enquiries.created_at', 'DESC')->findAll();

        return $this->respond([
            'status'    => 200,
            'role'      => $role,
            'count'     => count($enquiries),
            'enquiries' => $enquiries
        ]);
    }
}
