<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudentFeesModel;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;   

class MarkFeesController extends BaseController
{
    use ResponseTrait; 
    
    protected $session;
    protected $feesModel;
    protected $studentModel;

    public function __construct()
    {
        $this->feesModel    = new StudentFeesModel();
        $this->studentModel = new UserModel();
        $this->session      = session();
    }

    
    public function index()
    {
        $feesModel    = new StudentFeesModel();
        $studentModel = new UserModel();

        $data['students'] = $studentModel->where('role', 'user')->orderBy('id', 'DESC')->findAll();
        // echo "<pre>";
        // print_r($data);die;

        $data['fees'] = $feesModel
            ->select('student_fees.*, users.name as student_name')
            ->join('users', 'users.id = student_fees.student_id')
            ->orderBy('student_fees.id', 'DESC')
            ->findAll();

        return view('admin/markfees/index', $data);
    }

    public function add()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)
                ->setJSON(['status' => false, 'message' => 'Method not allowed']);
        }

        $feesModel    = new StudentFeesModel();
        $studentModel = new UserModel();

        $studentId = $this->request->getPost('student_id');
        $student   = $studentModel->find($studentId);

        if (!$student) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Student not found.'
            ]);
        }

        // Get start_date and end_date from request
        $startDate = $this->request->getPost('start_date');
        $endDate   = $this->request->getPost('end_date');

        if (!$startDate || !$endDate) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Start Date and End Date are required.'
            ]);
        }

        if (strtotime($endDate) < strtotime($startDate)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'End Date cannot be earlier than Start Date.'
            ]);
        }

        $data = [
            'student_id'  => $studentId,
            'amount'      => $this->request->getPost('amount'),
            'status'      => 'unpaid',
            'paid_date'   => null,
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'next_due_date' => date('Y-m-d', strtotime('+1 month'))
        ];

        if ($feesModel->insert($data)) {
            $data['id']           = $feesModel->getInsertID();
            $data['student_name'] = $student['name'];

            return $this->response->setJSON([
                'status'  => true,
                'message' => 'New fee record added successfully.',
                'data'    => $data
            ]);
        }

        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Failed to add fee record.',
            'errors'  => $feesModel->errors()
        ]);
    }

    public function markPaid($id)
    {
        $userId    = $this->session->get('user_id'); 
        $feesModel = new StudentFeesModel();
        $fee       = $feesModel->find($id);

        if (!$fee) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Fee record not found.'
            ]);
        }

        $updateData = [
            'status'        => 'paid',
            'coach_id'      => $userId,
            'paid_date'     => date('Y-m-d H:i:s'),
            'next_due_date' => date('Y-m-d', strtotime('+1 month'))
        ];

        if ($feesModel->update($id, $updateData)) {
            return $this->response->setJSON([
                'status'    => true,
                'message'   => 'Fees marked as Paid.',
                'paid_date' => $updateData['paid_date']
            ]);
        }

        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Failed to mark as Paid.'
        ]);
    }

    public function markUnpaid($id)
    {
        $userId    = $this->session->get('user_id');
        $feesModel = new StudentFeesModel();
        $fee       = $feesModel->find($id);

        if (!$fee) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Fee record not found.'
            ]);
        }

        $updateData = [
            'status'    => 'unpaid',
            'coach_id'  => $userId,
            'paid_date' => null
        ];

        if ($feesModel->update($id, $updateData)) {
            return $this->response->setJSON([
                'status'  => true,
                'message' => 'Fees marked as Unpaid.'
            ]);
        }

        return $this->response->setJSON([
            'status'  => false,
            'message' => 'Failed to mark as Unpaid.'
        ]);
    }
    
    
    
    // ---------------------------------

    public function indexAPI()
    {
        $feesModel = new StudentFeesModel();
    
        $fees = $feesModel
            ->select('student_fees.*, users.name as student_name')
            ->join('users', 'users.id = student_fees.student_id')
            ->orderBy('student_fees.id', 'DESC')
            ->findAll();
    
        return $this->respond([
            'status'  => true,
            'message' => 'Fees list fetched successfully',
            'data'    => $fees
        ]);
    }

    /**
     * POST /api/fees/add
     */
    public function addAPI()
    {
        $json = $this->request->getJSON(true); // true = associative array
    
        $studentId = $json['student_id'] ?? null;
        $student   = $this->studentModel->find($studentId);
    
        if (!$student) {
            return $this->failNotFound('Student not found.');
        }
    
        $startDate = $json['start_date'] ?? null;
        $endDate   = $json['end_date'] ?? null;
    
        if (!$startDate || !$endDate) {
            return $this->failValidationErrors('Start Date and End Date are required.');
        }
    
        if (strtotime($endDate) < strtotime($startDate)) {
            return $this->failValidationErrors('End Date cannot be earlier than Start Date.');
        }
    
        $data = [
            'student_id'    => $studentId,
            'amount'        => $json['amount'] ?? 0,
            'status'        => 'unpaid',
            'paid_date'     => null,
            'start_date'    => $startDate,
            'end_date'      => $endDate,
            'next_due_date' => date('Y-m-d', strtotime('+1 month'))
        ];
    
        if ($this->feesModel->insert($data)) {
            $data['id']           = $this->feesModel->getInsertID();
            $data['student_name'] = $student['name'];
    
            return $this->respondCreated([
                'status'  => true,
                'message' => 'New fee record added successfully.',
                'data'    => $data
            ]);
        }
    
        return $this->failValidationErrors($this->feesModel->errors());
    }

    /**
     * POST /api/fees/markPaid/{id}
     */
    public function markPaidAPI($id = null)
    {
        $fee = $this->feesModel->find($id);
        if (!$fee) {
            return $this->failNotFound('Fee record not found.');
        }

        $updateData = [
            'status'        => 'paid',
            'paid_date'     => date('Y-m-d H:i:s'),
            'next_due_date' => date('Y-m-d', strtotime('+1 month'))
        ];

        if ($this->feesModel->update($id, $updateData)) {
            return $this->respond([
                'status'  => true,
                'message' => 'Fees marked as Paid.',
                'data'    => [
                    'paid_date'     => $updateData['paid_date'],
                    'next_due_date' => $updateData['next_due_date']
                ]
            ]);
        }

        return $this->fail('Failed to mark as Paid.');
    }

    /**
     * POST /api/fees/markUnpaid/{id}
     */
    public function markUnpaidAPI($id = null)
    {
        $fee = $this->feesModel->find($id);
        if (!$fee) {
            return $this->failNotFound('Fee record not found.');
        }

        $updateData = [
            'status'    => 'unpaid',    
            'paid_date' => null
        ];

        if ($this->feesModel->update($id, $updateData)) {
            return $this->respond([
                'status'  => true,
                'message' => 'Fees marked as Unpaid.'
            ]);
        }

        return $this->fail('Failed to mark as Unpaid.');
    }
    

    // public function add()
    // {
    //     if (!$this->request->isAJAX()) {
    //         return $this->response->setStatusCode(405)
    //             ->setJSON(['status' => false, 'message' => 'Method not allowed']);
    //     }

    //     $feesModel    = new StudentFeesModel();
    //     $studentModel = new UserModel();

    //     $studentId = $this->request->getPost('student_id');
    //     $student   = $studentModel->find($studentId);

    //     if (!$student) {
    //         return $this->response->setJSON([
    //             'status'  => false,
    //             'message' => 'Student not found.'
    //         ]);
    //     }

    //     $data = [
    //         'student_id' => $studentId,
    //         'amount'     => $this->request->getPost('amount'),
    //         'status'     => 'unpaid',
    //         'paid_date'  => null,
    //         'next_due_date' => date('Y-m-d', strtotime('+1 month'))
    //     ];

    //     if ($feesModel->insert($data)) {
    //         $data['id']           = $feesModel->getInsertID();
    //         $data['student_name'] = $student['name'];

    //         return $this->response->setJSON([
    //             'status'  => true,
    //             'message' => 'New fee record added successfully.',
    //             'data'    => $data
    //         ]);
    //     }

    //     return $this->response->setJSON([
    //         'status'  => false,
    //         'message' => 'Failed to add fee record.',
    //         'errors'  => $feesModel->errors()
    //     ]);
    // }

    // public function markPaid($id)
    // {
    //     $studentId = $this->session->get('user_id');
    //     $feesModel = new StudentFeesModel();
    //     $fee = $feesModel->find($id);

    //     if (!$fee) {
    //         return $this->response->setJSON([
    //             'status'  => false,
    //             'message' => 'Fee record not found.'
    //         ]);
    //     }

    //     $updateData = [
    //         'status'    => 'paid',
    //         'coach_id'    => $studentId,
    //         'paid_date' => date('Y-m-d H:i:s'),
    //         'next_due_date' => date('Y-m-d', strtotime('+1 month'))
    //     ];

    //     $feesModel->update($id, $updateData);

    //     return $this->response->setJSON([
    //         'status'    => true,
    //         'message'   => 'Fees marked as Paid.',
    //         'paid_date' => $updateData['paid_date']
    //     ]);
    // }

    // public function markUnpaid($id)
    // {
    //     $studentId = $this->session->get('user_id');
    //     $feesModel = new StudentFeesModel();
    //     $fee = $feesModel->find($id);

    //     if (!$fee) {
    //         return $this->response->setJSON([
    //             'status'  => false,
    //             'message' => 'Fee record not found.'
    //         ]);
    //     }

    //     $updateData = [
    //         'coach_id'    => $studentId,
    //         'status'    => 'unpaid',
    //         'paid_date' => null
    //     ];

    //     $feesModel->update($id, $updateData);

    //     return $this->response->setJSON([
    //         'status'  => true,
    //         'message' => 'Fees marked as Unpaid.'
    //     ]);
    // }
}
