<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\StudentFeesModel;
use App\Models\ScannedPassModel;
use App\Models\GatePassModel;

class SecurityGateController extends BaseController
{
    protected $userModel;
    protected $studentFeesModel;
    protected $passModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->studentFeesModel = new StudentFeesModel();
        $this->passModel = new GatePassModel();
    }

    public function index()
    {
        return view('admin/security_gate_scanner');
    }

    private function parseVisitorQR($text)
    {
        $data = [
            'name'    => '',
            'phone'   => '',
            'purpose' => '',
            'date'    => ''
        ];
    
        preg_match('/Name:\s*([^P]+)/', $text, $name);
        preg_match('/Phone:\s*([0-9]+)/', $text, $phone);
        preg_match('/Purpose:\s*([^D]+)/', $text, $purpose);
        preg_match('/Date:\s*(.*)$/', $text, $date);
    
        $data['name']    = trim($name[1] ?? '');
        $data['phone']   = trim($phone[1] ?? '');
        $data['purpose'] = trim($purpose[1] ?? '');
        $data['date']    = trim($date[1] ?? '');
    
        return $data;
    }
    
    public function apiVisitor_passes()
    {
        $this->response->setHeader('Content-Type', 'application/json');
    
        $model = new ScannedPassModel();
        $date = $this->request->getVar('date');
    
        if ($date) {
            $visitors = $model->where('DATE(scanned_at)', $date)
                ->like('qr_code', 'Visitor Pass')
                ->orderBy('id', 'DESC')
                ->findAll();
        } else {
            $visitors = $model->getVisitorPassList();
        }
    
        foreach ($visitors as &$v) {
            $v['parsed'] = $this->parseVisitorQR($v['qr_code']);
        }
    
        return $this->response->setJSON([
            'status'   => true,
            'date'     => $date,
            'count'    => count($visitors),
            'visitors' => $visitors
        ]);
    }

    public function visitor_pass_list()
    {
        $model = new ScannedPassModel();
    
        $date = $this->request->getVar('date');
    
        if ($date) {
            $visitors = $model->where('DATE(scanned_at)', $date)
                              ->like('qr_code', 'Visitor Pass')
                              ->orderBy('id', 'DESC')
                              ->findAll();
        } else {
            $visitors = $model->getVisitorPassList();
        }
    
        // Parse QR code
        foreach ($visitors as &$v) {
            $v['parsed'] = $this->parseVisitorQR($v['qr_code']);
        }
    
        return view('admin/security/visitor_pass_list', [
            'visitors' => $visitors,
            'date'     => $date
        ]);
    }
    
    public function export_excel()
    {
    // -------------------------------
    // STOP ALL DEBUG OUTPUT
    // -------------------------------

    // Disable Debugbar (CI 4.6.x compatible)
    $toolbar = config('Toolbar');
    if ($toolbar) {
        $toolbar->collectors = [];
    }

    // Disable Kint
    if (class_exists('\Kint')) {
        \Kint::$enabled_mode = 0;
    }

    // Clear ALL output buffers
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    // -------------------------------

    $date = $this->request->getVar('date');
    $model = new ScannedPassModel();

    if ($date) {
        $visitors = $model->where('DATE(scanned_at)', $date)
            ->like('qr_code', 'Visitor Pass')
            ->findAll();
    } else {
        $visitors = $model->getVisitorPassList();
    }

    foreach ($visitors as &$v) {
        $v['parsed'] = $this->parseVisitorQR($v['qr_code']);
    }

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Visitor_Report_" . ($date ?: date('Ymd')) . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "ID\tName\tPhone\tPurpose\tDate\tScanned At\n";

    foreach ($visitors as $v) {
        echo $v['id'] . "\t" .
             $v['parsed']['name'] . "\t" .
             $v['parsed']['phone'] . "\t" .
             $v['parsed']['purpose'] . "\t" .
             $v['parsed']['date'] . "\t" .
             $v['scanned_at'] . "\n";
    }

    exit;
}
    
    // public function scan()
    // {
    //     if (! $this->request->is('post')) {
    //         return $this->response->setJSON([
    //             'status'  => 'error',
    //             'message' => 'Invalid request method'
    //         ]);
    //     }
    
    //     $qrCodeData = $this->request->getPost('qr_code_data');
    
    //     $scannedModel = new \App\Models\ScannedPassModel();
    
    //     // Check if already scanned
    //     $alreadyScanned = $scannedModel->where('qr_code', $qrCodeData)->first();
    
    //     if ($alreadyScanned) {
    //         return $this->response->setJSON([
    //             'status'  => 'expired',
    //             'message' => 'This QR Code has already been used!',
    //             'scanned_at' => $alreadyScanned['scanned_at']
    //         ]);
    //     }
    
    //     // Insert new scan
    //     $scannedModel->insert([
    //         'qr_code' => $qrCodeData,
    //         'scanned_at' => date('Y-m-d H:i:s')
    //     ]);
    
    //     // ðŸ”¥ Same parsing logic as your code
    //     $details = [];
    //     $data = json_decode($qrCodeData, true);
    
    //     if ($data && is_array($data)) {
    //         foreach ($data as $key => $value) {
    //             $details[] = [
    //                 'field' => ucfirst(str_replace('_', ' ', $key)),
    //                 'value' => $value
    //             ];
    //         }
    //     } else {
    //         preg_match_all('/([\w\s]+):\s*([^\n]+)/', $qrCodeData, $matches, PREG_SET_ORDER);
    
    //         if (!empty($matches)) {
    //             foreach ($matches as $match) {
    //                 $field = trim($match[1]);
    //                 $value = trim($match[2]);
    
    //                 if ($field === 'Pass Type' && str_contains($value, 'Valid Till')) {
    //                     [$passType, $validTill] = explode('Valid Till:', $value, 2);
    //                     $details[] = ['field' => 'Pass Type', 'value' => trim($passType)];
    //                     $details[] = ['field' => 'Valid Till', 'value' => trim($validTill)];
    //                 } else {
    //                     $details[] = ['field' => $field, 'value' => $value];
    //                 }
    //             }
    //         } else {
    //             $details[] = ['field' => 'Pass Details', 'value' => $qrCodeData];
    //         }
    //     }
    
    //     return $this->response->setJSON([
    //         'status'  => 'green',
    //         'message' => 'Pass Valid',
    //         'details' => $details
    //     ]);
    // }
    
    public function scan()
    {
        if (! $this->request->is('post')) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid request method'
            ]);
        }
    
        $qrCodeData = $this->request->getPost('qr_code_data');
    
        if (empty($qrCodeData)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'QR code data missing'
            ]);
        }
    
        $scannedModel = new \App\Models\ScannedPassModel();
    
        $data = json_decode($qrCodeData, true);
        
        if (json_last_error() === JSON_ERROR_NONE && isset($data['student_id'], $data['valid_until'])) {
    
            $studentId   = $data['student_id'];
            $validUntil  = $data['valid_until'];
            $validUntilDate = strtotime($validUntil);
            $currentDate = strtotime(date('Y-m-d'));
    
            $studentModel = new \App\Models\UserModel(); 
            $student = $studentModel->find($studentId);
    
            if (! $student) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Student not found for this QR code.'
                ]);
            }
    
            if ($currentDate > $validUntilDate) {
                $status = 'expired';
                $message = 'Pass Expired';
            } else {
                $status = 'green';
                $message = 'Pass Valid';
            }
            $details = [
                ['field' => 'Student ID', 'value' => $student['id']],
                ['field' => 'Name', 'value' => $student['name'] ?? 'N/A'],
                ['field' => 'Email', 'value' => $student['email'] ?? 'N/A'],
                ['field' => 'Phone', 'value' => $student['phone'] ?? 'N/A'],
                ['field' => 'Valid Until', 'value' => $validUntil],
            ];
    
            return $this->response->setJSON([
                'status'  => $status,
                'message' => $message,
                'details' => $details
            ]);
        }
    
        $alreadyScanned = $scannedModel->where('qr_code', $qrCodeData)->first();
    
        if ($alreadyScanned) {
            return $this->response->setJSON([
                'status'  => 'expired',
                'message' => 'This QR Code has already been used!',
                'scanned_at' => $alreadyScanned['scanned_at']
            ]);
        }
    
        $scannedModel->insert([
            'qr_code' => $qrCodeData,
            'scanned_at' => date('Y-m-d H:i:s')
        ]);
    
        $details = [];
        preg_match_all('/([\w\s]+):\s*([^\n]+)/', $qrCodeData, $matches, PREG_SET_ORDER);
    
        if (!empty($matches)) {
            foreach ($matches as $match) {
                $details[] = [
                    'field' => trim($match[1]),
                    'value' => trim($match[2])
                ];
            }
        } else {
            $details[] = ['field' => 'Pass Details', 'value' => $qrCodeData];
        }
    
        return $this->response->setJSON([
            'status'  => 'green',
            'message' => 'Pass Valid',
            'details' => $details
        ]);
    }


    // public function scanAPI()
    // {
    //     if (!$this->request->is('post')) {
    //         return $this->response->setJSON([
    //             'status'  => 'error',
    //             'message' => 'Invalid request method. POST required.'
    //         ]);
    //     }
    
    //     $input = $this->request->getJSON(true);
    //     $qrCodeData = $input['qr_code_data'] ?? $this->request->getPost('qr_code_data') ?? null;
    
    //     if (!$qrCodeData || !is_string($qrCodeData)) {
    //         return $this->response->setJSON([
    //             'status'  => 'error',
    //             'message' => 'QR code data is missing or invalid.'
    //         ]);
    //     }
    
    //     // -----------------------
    //     // SCAN CHECK
    //     // -----------------------
    //     $scannedModel = new \App\Models\ScannedPassModel();
    //     $alreadyScanned = $scannedModel->where('qr_code', $qrCodeData)->first();
    
    //     if ($alreadyScanned) {
    //         return $this->response->setJSON([
    //             'status'  => 'expired',
    //             'message' => 'This QR Code has already been used!',
    //             'scanned_at' => $alreadyScanned['scanned_at']
    //         ]);
    //     }
    
    //     // -----------------------
    //     // PARSE QR DETAILS
    //     // -----------------------
    //     $details = [];
    //     $decodedJson = json_decode($qrCodeData, true);
    
    //     if (is_array($decodedJson)) {
    //         foreach ($decodedJson as $key => $value) {
    //             $details[$key] = $value;
    //         }
    //     } else {
    //         preg_match_all('/([\w\s]+):\s*([^\n]+)/', $qrCodeData, $matches, PREG_SET_ORDER);
    
    //         if (!empty($matches)) {
    //             foreach ($matches as $match) {
    //                 $field = trim($match[1]);
    //                 $value = trim($match[2]);
    
    //                 if ($field === 'Pass Type' && stripos($value, 'Valid Till') !== false) {
    //                     [$passType, $validTill] = explode('Valid Till:', $value, 2);
    //                     $details['Pass Type'] = trim($passType);
    //                     $details['Valid Till'] = trim($validTill);
    //                 } else {
    //                     $details[$field] = $value;
    //                 }
    //             }
    //         } else {
    //             $details['Pass Details'] = $qrCodeData;
    //         }
    //     }
    
    //     // -----------------------
    //     // EVENT TIME CHECK
    //     // -----------------------
    //     if (!empty($details['Event Date']) && !empty($details['Valid Till'])) {
    //         // Parse event date
    //         $eventDate = $details['Event Date']; // e.g., 2025-09-26
    //         // Parse time range
    //         if (preg_match('/(\d{2}:\d{2}:\d{2})\s*-\s*(\d{2}:\d{2}:\d{2})/', $details['Valid Till'], $timeMatches)) {
    //             $startTime = $eventDate . ' ' . $timeMatches[1];
    //             $endTime   = $eventDate . ' ' . $timeMatches[2];
    //             $currentTime = date('Y-m-d H:i:s');
    
    //             if ($currentTime < $startTime || $currentTime > $endTime) {
    //                 return $this->response->setJSON([
    //                     'status' => 'invalid_time',
    //                     'message' => 'This pass can only be scanned during event hours.'
    //                 ]);
    //             }
    //         }
    //     }
    
    //     // -----------------------
    //     // SAVE SCAN
    //     // -----------------------
    //     $scannedModel->insert([
    //         'qr_code' => $qrCodeData,
    //         'scanned_at' => date('Y-m-d H:i:s')
    //     ]);
    
    //     // Format details for output
    //     $formattedDetails = [];
    //     foreach ($details as $key => $value) {
    //         $formattedDetails[] = [
    //             'field' => $key,
    //             'value' => $value
    //         ];
    //     }
    
    //     return $this->response->setJSON([
    //         'status'  => 'green',
    //         'message' => 'Pass Valid',
    //         'details' => $formattedDetails
    //     ]);
    // }
    
    public function scanAPI()
      {
        if (! $this->request->is('post')) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid request method. Use POST.'
            ]);
        }

        $data = $this->request->getJSON(true);
        $qrCodeData = $data['qr_code_data'] ?? null;

        if (empty($qrCodeData)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'QR code data missing.'
            ]);
        }

        $scannedModel = new ScannedPassModel();

        // Try to decode as JSON first
        $decoded = json_decode($qrCodeData, true);

        // ✅ CASE 1: Proper JSON QR format
        if (json_last_error() === JSON_ERROR_NONE && isset($decoded['student_id'], $decoded['valid_until'])) {
            $studentId  = $decoded['student_id'];
            $validUntil = $decoded['valid_until'];
            $validUntilDate = strtotime($validUntil);
            $currentDate = strtotime(date('Y-m-d'));

            $studentModel = new UserModel();
            $student = $studentModel->find($studentId);

            if (!$student) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Student not found for this QR code.'
                ]);
            }

            if ($currentDate > $validUntilDate) {
                $status = 'expired';
                $message = 'Pass expired';
            } else {
                $status = 'green';
                $message = 'Pass valid';
            }

            $details = [
                ['field' => 'Student ID', 'value' => $student['id']],
                ['field' => 'Name', 'value' => $student['name'] ?? 'N/A'],
                ['field' => 'Email', 'value' => $student['email'] ?? 'N/A'],
                ['field' => 'Phone', 'value' => $student['phone'] ?? 'N/A'],
                ['field' => 'Valid Until', 'value' => $validUntil],
            ];

            return $this->response->setJSON([
                'status'  => $status,
                'message' => $message,
                'details' => $details
            ]);
        }

        // ✅ CASE 2: Raw string or text QR content
        $alreadyScanned = $scannedModel->where('qr_code', $qrCodeData)->first();

        if ($alreadyScanned) {
            return $this->response->setJSON([
                'status'  => 'expired',
                'message' => 'This QR Code has already been used!',
                'scanned_at' => $alreadyScanned['scanned_at']
            ]);
        }

        // Save scanned record
        $scannedModel->insert([
            'qr_code' => $qrCodeData,
            'scanned_at' => date('Y-m-d H:i:s')
        ]);

        // Extract details from raw text format
        $details = [];
        preg_match_all('/([\w\s]+):\s*([^\n]+)/', $qrCodeData, $matches, PREG_SET_ORDER);

        if (!empty($matches)) {
            foreach ($matches as $match) {
                $details[] = [
                    'field' => trim($match[1]),
                    'value' => trim($match[2])
                ];
            }
        } else {
            $details[] = [
                'field' => 'Pass Details',
                'value' => $qrCodeData
            ];
        }

        return $this->response->setJSON([
            'status'  => 'green',
            'message' => 'Pass valid',
            'details' => $details
        ]);
    }
    // {
    //     if (!$this->request->is('post')) {
    //         return $this->response->setJSON([
    //             'status'  => 'error',
    //             'message' => 'Invalid request method. POST required.'
    //         ]);
    //     }
    
    //     $input = $this->request->getJSON(true);
    //     $qrCodeData = $input['qr_code_data'] ?? $this->request->getPost('qr_code_data') ?? null;
    
    //     if (!$qrCodeData || !is_string($qrCodeData)) {
    //         return $this->response->setJSON([
    //             'status'  => 'error',
    //             'message' => 'QR code data is missing or invalid.'
    //         ]);
    //     }
    
    //     $scannedModel = new \App\Models\ScannedPassModel();
    
    //     // -----------------------
    //     // âœ… CASE 1: JSON-based student pass
    //     // -----------------------
    //     $decodedJson = json_decode($qrCodeData, true);
    
    //     if (json_last_error() === JSON_ERROR_NONE && isset($decodedJson['student_id'], $decodedJson['valid_until'])) {
    
    //         $studentId   = $decodedJson['student_id'];
    //         $validUntil  = $decodedJson['valid_until'];
    //         $validUntilDate = strtotime($validUntil);
    //         $currentDate = strtotime(date('Y-m-d'));
    
    //         // Fetch student details
    //         $studentModel = new \App\Models\UserModel(); 
    //         $student = $studentModel->find($studentId);
    
    //         if (!$student) {
    //             return $this->response->setJSON([
    //                 'status'  => 'error',
    //                 'message' => 'Student not found for this QR code.'
    //             ]);
    //         }
    
    //         // Check validity
    //         if ($currentDate > $validUntilDate) {
    //             $status = 'expired';
    //             $message = 'Pass Expired';
    //         } else {
    //             $status = 'green';
    //             $message = 'Pass Valid';
    //         }
    
    //         // Prepare student details
    //         $formattedDetails = [
    //             ['field' => 'Student ID', 'value' => $student['id']],
    //             ['field' => 'Name', 'value' => $student['name'] ?? 'N/A'],
    //             ['field' => 'Email', 'value' => $student['email'] ?? 'N/A'],
    //             ['field' => 'Phone', 'value' => $student['phone'] ?? 'N/A'],
    //             ['field' => 'Valid Until', 'value' => $validUntil],
    //         ];
    
    //         return $this->response->setJSON([
    //             'status'  => $status,
    //             'message' => $message,
    //             'details' => $formattedDetails
    //         ]);
    //     }
    
    //     // -----------------------
    //     // âœ… CASE 2: Regular (event/time) QR passes
    //     // -----------------------
    //     $alreadyScanned = $scannedModel->where('qr_code', $qrCodeData)->first();
    
    //     if ($alreadyScanned) {
    //         return $this->response->setJSON([
    //             'status'  => 'expired',
    //             'message' => 'This QR Code has already been used!',
    //             'scanned_at' => $alreadyScanned['scanned_at']
    //         ]);
    //     }
    
    //     // Parse text details
    //     $details = [];
    //     preg_match_all('/([\w\s]+):\s*([^\n]+)/', $qrCodeData, $matches, PREG_SET_ORDER);
    
    //     if (!empty($matches)) {
    //         foreach ($matches as $match) {
    //             $field = trim($match[1]);
    //             $value = trim($match[2]);
    
    //             if ($field === 'Pass Type' && stripos($value, 'Valid Till') !== false) {
    //                 [$passType, $validTill] = explode('Valid Till:', $value, 2);
    //                 $details['Pass Type'] = trim($passType);
    //                 $details['Valid Till'] = trim($validTill);
    //             } else {
    //                 $details[$field] = $value;
    //             }
    //         }
    //     } else {
    //         $details['Pass Details'] = $qrCodeData;
    //     }
    
    //     // -----------------------
    //     // EVENT TIME CHECK
    //     // -----------------------
    //     if (!empty($details['Event Date']) && !empty($details['Valid Till'])) {
    //         $eventDate = $details['Event Date'];
    
    //         if (preg_match('/(\d{2}:\d{2}:\d{2})\s*-\s*(\d{2}:\d{2}:\d{2})/', $details['Valid Till'], $timeMatches)) {
    //             $startTime = $eventDate . ' ' . $timeMatches[1];
    //             $endTime   = $eventDate . ' ' . $timeMatches[2];
    //             $currentTime = date('Y-m-d H:i:s');
    
    //             if ($currentTime < $startTime || $currentTime > $endTime) {
    //                 return $this->response->setJSON([
    //                     'status' => 'invalid_time',
    //                     'message' => 'This pass can only be scanned during event hours.'
    //                 ]);
    //             }
    //         }
    //     }
    
    //     // -----------------------
    //     // SAVE SCAN (for normal passes)
    //     // -----------------------
    //     $scannedModel->insert([
    //         'qr_code' => $qrCodeData,
    //         'scanned_at' => date('Y-m-d H:i:s')
    //     ]);
    
    //     // Format for output
    //     $formattedDetails = [];
    //     foreach ($details as $key => $value) {
    //         $formattedDetails[] = [
    //             'field' => $key,
    //             'value' => $value
    //         ];
    //     }
    
    //     return $this->response->setJSON([
    //         'status'  => 'green',
    //         'message' => 'Pass Valid',
    //         'details' => $formattedDetails
    //     ]);
    // }

}
