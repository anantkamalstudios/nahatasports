<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\StudentFeesModel;
use App\Models\GatePassModel;
use CodeIgniter\API\ResponseTrait;

class FeesModule extends BaseController
{
    use ResponseTrait;
    protected $userModel;
    protected $feesModel;
    protected $passModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->feesModel = new StudentFeesModel();
        $this->passModel = new GatePassModel();
    }

    // Admin dashboard + API
    // public function index()
    // {
    //     // ✅ Fetch all paid fee records
    //     $paidFees = $this->feesModel
    //         ->where('status', 'paid')
    //         ->orderBy('id', 'DESC')
    //         ->findAll();
    
    //     $studentsData   = [];
    //     $pendingCount   = 0;
    //     $confirmedToday = 0;
    
    //     foreach ($paidFees as $latestFee) {
    //         $studentId = $latestFee['student_id'];
    
    //         // Fetch student info
    //         $student = $this->userModel->where('id', $studentId)
    //                                   ->where('role', 'user')
    //                                   ->first();
    //         if (!$student) continue; 
    
    //         // Coach name
    //         $coachName = null;
    //         if (!empty($latestFee['coach_id'])) {
    //             $coach = $this->userModel->find($latestFee['coach_id']);
    //             $coachName = $coach['name'] ?? null;
    //         }
    
    //         // Gate pass
    //         $gatePass = $this->passModel
    //             ->where('student_id', $studentId)
    //             ->orderBy('id', 'DESC')
    //             ->first();
    
    //         // Pending count (for admin_status pending)
    //         if (($latestFee['admin_status'] ?? 'pending') === 'pending') {
    //             $pendingCount++;
    //         }
    
    //         // Confirmed today
    //         if (
    //             ($latestFee['admin_status'] ?? '') === 'approved'
    //             && !empty($latestFee['updated_at'])
    //             && date('Y-m-d', strtotime($latestFee['updated_at'])) === date('Y-m-d')
    //         ) {
    //             $confirmedToday++;
    //         }
    
    //         $studentsData[] = [
    //             'student'   => $student,
    //             'fee'       => $latestFee,
    //             'coachName' => $coachName,
    //             'gatePass'  => $gatePass
    //         ];
    //     }
    //     // print_r($studentsData);die;
    //     // API JSON
    //     if ($this->isApiRequest()) {
    //         return $this->response->setJSON([
    //             'status' => true,
    //             'data'   => $studentsData,
    //             'stats'  => [
    //                 'pendingCount'   => $pendingCount,
    //                 'confirmedToday' => $confirmedToday,
    //                 'totalRecords'   => count($studentsData)
    //             ]
    //         ]);
    //     }
    
    //     // Web view
    //     return view('admin/fees_module', [
    //         'studentsData'   => $studentsData,
    //         'pendingCount'   => $pendingCount,
    //         'confirmedToday' => $confirmedToday,
    //         'totalRecords'   => count($studentsData)
    //     ]);
    // }
    
    public function index()
    {
        // Fetch all paid fee records
        $paidFees = $this->feesModel
            ->where('status', 'paid')
            ->orderBy('id', 'DESC')
            ->findAll();
    
        $studentsData   = [];
        $pendingCount   = 0;
        $confirmedToday = 0;
    
        foreach ($paidFees as $latestFee) {
            $studentId = $latestFee['student_id'];
    
            // Fetch student info from UserModel
            $student = $this->userModel->where('id', $studentId)
                                       ->where('role', 'user')
                                       ->first();
            if (!$student) continue;
    
            // Coach name
            $coachName = null;
            if (!empty($latestFee['coach_id'])) {
                $coach = $this->userModel->find($latestFee['coach_id']);
                $coachName = $coach['name'] ?? 'N/A';
            }
    
            // Gate pass
            $gatePass = $this->passModel
                ->where('student_id', $studentId)
                ->orderBy('id', 'DESC')
                ->first();
    
            // Pending count
            if (($latestFee['admin_status'] ?? 'pending') === 'pending') {
                $pendingCount++;
            }
    
            // Confirmed today
            if (
                ($latestFee['admin_status'] ?? '') === 'approved' &&
                !empty($latestFee['updated_at']) &&
                date('Y-m-d', strtotime($latestFee['updated_at'])) === date('Y-m-d')
            ) {
                $confirmedToday++;
            }
    
            $studentsData[] = [
                'student'   => $student,
                'fee'       => $latestFee,
                'coachName' => $coachName,
                'gatePass'  => $gatePass
            ];
        }
    
        // API JSON
        if ($this->isApiRequest()) {
            return $this->response->setJSON([
                'status' => true,
                'data'   => $studentsData,
                'stats'  => [
                    'pendingCount'   => $pendingCount,
                    'confirmedToday' => $confirmedToday,
                    'totalRecords'   => count($studentsData)
                ]
            ]);
        }
    
        // Web view
        return view('admin/fees_module', [
            'studentsData'   => $studentsData,
            'pendingCount'   => $pendingCount,
            'confirmedToday' => $confirmedToday,
            'totalRecords'   => count($studentsData)
        ]);
    }

    // API
    public function api()
    {
        // Fetch all paid fee records
        $paidFees = $this->feesModel
            ->where('status', 'paid')
            ->orderBy('id', 'DESC')
            ->findAll();
    
        $studentsData   = [];
        $pendingCount   = 0;
        $confirmedToday = 0;
    
        foreach ($paidFees as $latestFee) {
            $studentId = $latestFee['student_id'];
    
            // Fetch student info
            $student = $this->userModel->where('id', $studentId)
                                       ->where('role', 'user')
                                       ->first();
            if (!$student) continue; 
    
            // Coach name
            $coachName = null;
            if (!empty($latestFee['coach_id'])) {
                $coach = $this->userModel->find($latestFee['coach_id']);
                $coachName = $coach['name'] ?? null;
            }
    
            // Gate pass
            $gatePass = $this->passModel
                ->where('student_id', $studentId)
                ->orderBy('id', 'DESC')
                ->first();
    
            // Pending count
            if (($latestFee['admin_status'] ?? 'pending') === 'pending') {
                $pendingCount++;
            }
    
            // Confirmed today
            if (
                ($latestFee['admin_status'] ?? '') === 'approved'
                && !empty($latestFee['updated_at'])
                && date('Y-m-d', strtotime($latestFee['updated_at'])) === date('Y-m-d')
            ) {
                $confirmedToday++;
            }
    
            $studentsData[] = [
                'student'   => $student,
                'fee'       => $latestFee,
                'coachName' => $coachName,
                'gatePass'  => $gatePass
            ];
        }
    
        return $this->response->setJSON([
            'status' => true,
            'data'   => $studentsData,
            'stats'  => [
                'pendingCount'   => $pendingCount,
                'confirmedToday' => $confirmedToday,
                'totalRecords'   => count($studentsData)
            ]
        ]);
    }
    
    public function approveFee($feeId)
    {
        if (! $this->request->is('post')) {
            return $this->fail('Invalid request method', 405);
        }
    
        $fee = $this->feesModel->find($feeId);
        if (! $fee) {
            return $this->failNotFound('Fee record not found');
        }
    
        // Use end_date as valid_until
        $validUntil = !empty($fee['end_date'])
            ? date('Y-m-d', strtotime($fee['end_date']))
            : date('Y-m-d', strtotime('+30 days')); // fallback
    
        // Update fee record with admin_status and valid_until
        $this->feesModel->update($feeId, [
            'admin_status' => 'approved',
            'valid_until'  => $validUntil,
            'updated_at'   => date('Y-m-d H:i:s')
        ]);
    
        // Generate QR code payload
        $qrPayload = [
            'student_id'  => (int) $fee['student_id'],
            'valid_until' => $validUntil
        ];
        $qrData = json_encode($qrPayload);
    
        $qrUrl = 'https://quickchart.io/qr'
            . '?text=' . urlencode($qrData)
            . '&size=250'
            . '&margin=5'
            . '&format=png';
    
        $qrImage = @file_get_contents($qrUrl);
        if (! $qrImage) {
            return $this->fail('Failed to generate QR Code');
        }
    
        $qrBase64 = 'data:image/png;base64,' . base64_encode($qrImage);
    
        // Prepare gate pass data
        $passData = [
            'student_id'  => (int) $fee['student_id'],
            'qr_code'     => $qrBase64,
            'valid_until' => $validUntil,
            'status'      => (strtotime($validUntil) >= strtotime(date('Y-m-d'))) ? 'active' : 'expired',
            'updated_at'  => date('Y-m-d H:i:s'),
        ];
    
        // Insert or update gate pass
        $existingPass = $this->passModel
            ->where('student_id', $fee['student_id'])
            ->orderBy('id', 'DESC')
            ->first();
    
        if ($existingPass) {
            $this->passModel->update($existingPass['id'], $passData);
        } else {
            $passData['created_at'] = date('Y-m-d H:i:s');
            $this->passModel->insert($passData);
        }
    
        return $this->respond([
            'status'    => true,
            'message'   => '✅ Fee approved & gate pass generated',
            'studentId' => (int) $fee['student_id'],
            'pass'      => $passData
        ]);
    }
    
    
    

    public function rejectFee($feeId)
    {
        $fee = $this->feesModel->find($feeId);
        if (!$fee) {
            return $this->respond([
                'status'  => false,
                'message' => 'Fee not found'
            ], 404);
        }

        $this->feesModel->update($feeId, [
            'admin_status' => 'rejected',
            'updated_at'   => date('Y-m-d H:i:s')
        ]);

        return $this->respond([
            'status'  => true,
            'message' => 'Fee rejected',
            'data'    => ['feeId' => $feeId]
        ], 200);
    }



    // api
    /**
     * Approve Fee & Generate Gate Pass
     * POST /api/fees/approve/{feeId}
     */
    public function approveFeeAPI($feeId = null)
    {
        if (!$this->request->is('post')) {
            return $this->fail('Invalid request method', 405);
        }

        $fee = $this->feesModel->find($feeId);
        // print_r($fee);die;
        if (!$fee) {
            return $this->failNotFound('Fee record not found');
        }

        // Use end_date as valid_until
        $validUntil = !empty($fee['end_date'])
            ? date('Y-m-d', strtotime($fee['end_date']))
            : date('Y-m-d', strtotime('+30 days'));

        // Update fee record
        $this->feesModel->update($feeId, [
            'admin_status' => 'approved',
            'valid_until'  => $validUntil,
            'updated_at'   => date('Y-m-d H:i:s')
        ]);

        // Generate QR code
        $qrPayload = [
            'student_id'  => (int) $fee['student_id'],
            'valid_until' => $validUntil
        ];
        $qrData = json_encode($qrPayload);

        $qrUrl = 'https://quickchart.io/qr?text=' . urlencode($qrData) . '&size=250&margin=5&format=png';
        $qrImage = @file_get_contents($qrUrl);
        if (!$qrImage) {
            return $this->fail('Failed to generate QR Code');
        }

        $qrBase64 = 'data:image/png;base64,' . base64_encode($qrImage);

        // Gate pass data
        $passData = [
            'student_id'  => (int) $fee['student_id'],
            'qr_code'     => $qrBase64,
            'valid_until' => $validUntil,
            'status'      => (strtotime($validUntil) >= strtotime(date('Y-m-d'))) ? 'active' : 'expired',
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        // Insert or update pass
        $existingPass = $this->passModel
            ->where('student_id', $fee['student_id'])
            ->orderBy('id', 'DESC')
            ->first();

        if ($existingPass) {
            $this->passModel->update($existingPass['id'], $passData);
        } else {
            $passData['created_at'] = date('Y-m-d H:i:s');
            $this->passModel->insert($passData);
        }

        return $this->respond([
            'status'    => true,
            'message'   => '✅ Fee approved & gate pass generated',
            'studentId' => (int) $fee['student_id'],
            'pass'      => $passData
        ]);
    }

    /**
     * Reject Fee
     * POST /api/fees/reject/{feeId}
     */
    public function rejectFeeAPI($feeId = null)
    {
        if (!$this->request->is('post')) {
            return $this->fail('Invalid request method', 405);
        }

        $fee = $this->feesModel->find($feeId);
        if (!$fee) {
            return $this->respond([
                'status'  => false,
                'message' => 'Fee not found'
            ], 404);
        }

        $this->feesModel->update($feeId, [
            'admin_status' => 'rejected',
            'updated_at'   => date('Y-m-d H:i:s')
        ]);

        return $this->respond([
            'status'  => true,
            'message' => '❌ Fee rejected',
            'data'    => ['feeId' => $feeId]
        ], 200);
    }




    // 🕒 Expire passes when due date passed (cron or manual)
    public function expirePasses()
    {
        $today = date('Y-m-d');
        $this->passModel
            ->where('status', 'active')
            ->where('valid_until <', $today)
            ->set(['status' => 'expired'])
            ->update();

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Expired passes updated'
        ]);
    }

    // 📌 Helpers
    private function isApiRequest(): bool
    {
        return $this->request->isAJAX() || str_contains($this->request->getHeaderLine('Accept'), 'application/json');
    }

    private function respondJson($status, $message, $data = [])
    {
        if (!$this->isApiRequest()) {
            return redirect()->back()->with($status ? 'success' : 'error', $message);
        }

        return $this->response->setJSON([
            'status'  => $status,
            'message' => $message,
            'data'    => $data
        ]);
    }
}
