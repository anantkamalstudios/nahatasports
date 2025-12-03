<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class LoginApiController extends BaseController
{
    protected $maxImageSize = 5 * 1024 * 1024; // 5 MB

    public function login()
    {
        $input = $this->request->getJSON(true);

        if (empty($input['email']) || empty($input['password'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Email and password are required',
                'data' => null
            ]);
        }

        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $password = $input['password'];

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            // Consider logging failed attempts (server-side) for brute-force protection
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid email or password',
                'data' => null
            ]);
        }

        // Remove sensitive fields before returning
        unset($user['password']);
        unset($user['reset_otp']);
        unset($user['otp_expiry']);
        if (isset($user['passcode'])) {
            unset($user['passcode']);
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Login successful',
            'data' => $user
        ]);
    }

    public function save_registration()
    {
        $userModel = new UserModel();

        $input = $this->request->getJSON(true);

        // Required fields
        $requiredFields = ['name', 'phone', 'email', 'password', 'confirmPassword'];
        foreach ($requiredFields as $field) {
            if (empty($input[$field])) {
                return $this->response->setJSON([
                    'status'  => false,
                    'message' => "Missing or empty field: $field",
                    'data'    => null
                ]);
            }
        }

        // Validate email
        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Invalid email format',
                'data'    => null
            ]);
        }

        if ($userModel->where('email', $input['email'])->first()) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Email already registered',
                'data'    => null
            ]);
        }

        if ($input['password'] !== $input['confirmPassword']) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Password and Confirm Password do not match',
                'data'    => null
            ]);
        }

        // Safe handling of base64 student photo
        $photoName = null;
        if (!empty($input['student_photo'])) {
            $result = $this->saveBase64Image($input['student_photo']);
            if ($result['success']) {
                $photoName = $result['filename'];
            } else {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Image upload failed: ' . $result['message'],
                    'data' => null
                ]);
            }
        }

        // Generate sequential student ID
        $lastUser   = $userModel->select('id_card')->orderBy('id', 'DESC')->first();
        $newNumber  = $lastUser ? (int) str_replace('STD', '', $lastUser['id_card']) + 1 : 1;
        $idCard     = 'STD' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        $data = [
            'name'           => $input['name'],
            'phone'          => $input['phone'],
            'parent_contact' => $input['parent_contact'] ?? null,
            'email'          => $input['email'],
            'dob'            => $input['dob'] ?? null,
            'id_card'        => $idCard,
            'blood_group'    => $input['blood_group'] ?? null,
            'gender'         => $input['gender'] ?? null,
            'passcode'       => !empty($input['passcode']) ? password_hash($input['passcode'], PASSWORD_DEFAULT) : null,
            'student_photo'  => $photoName,
            'password'       => password_hash($input['password'], PASSWORD_DEFAULT),
            'role'           => 'user',
        ];

        if ($userModel->insert($data)) {
            return $this->response->setJSON([
                'status'  => true,
                'message' => 'User registered successfully',
                'data'    => [
                    'id'      => $userModel->getInsertID(),
                    'id_card' => $idCard,
                    'name'    => $input['name'],
                    'email'   => $input['email'],
                    'photo'   => $photoName ? base_url("uploads/students/" . $photoName) : null
                ]
            ]);
        } else {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Failed to register user',
                'data'    => null
            ]);
        }
    }

    public function google_login()
    {
        $input = $this->request->getJSON(true);

        if (empty($input['idToken'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'idToken is required',
                'data' => null
            ]);
        }

        $idToken = $input['idToken'];

        // Verify via Google's tokeninfo endpoint (simple, reliable)
        $googleURL = "https://oauth2.googleapis.com/tokeninfo?id_token=" . urlencode($idToken);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $googleURL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if (!$response || $httpCode !== 200) {
            return $this->response->setJSON([
                'status' => false,
                'message' => "Google verification failed: " . ($curlError ?: "HTTP $httpCode"),
                'data' => null
            ]);
        }

        $google = json_decode($response, true);

        if (!isset($google['email'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid Google ID Token',
                'data' => $google
            ]);
        }

        // Check audience and issuer
        $WEB_CLIENT_ID = "69937713669-t3v8j3mlgt197meogeubie66aekekpi3.apps.googleusercontent.com";
        $validIssuers = ['accounts.google.com', 'https://accounts.google.com'];

        if (($google['aud'] ?? '') !== $WEB_CLIENT_ID) {
            return $this->response->setJSON([
                'status' => false,
                'message' => "Invalid token audience",
                'data' => $google
            ]);
        }
        if (!in_array($google['iss'] ?? '', $validIssuers, true)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => "Invalid token issuer",
                'data' => $google
            ]);
        }
        // Optionally check expiration if present
        if (isset($google['exp']) && intval($google['exp']) < time()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => "Token expired",
                'data' => $google
            ]);
        }

        $email = $google['email'];
        $name  = $google['name'] ?? '';
        $photo = $google['picture'] ?? '';

        $userModel = new UserModel();
        $existing = $userModel->where('email', $email)->first();

        if ($existing) {
            unset($existing['password'], $existing['reset_otp'], $existing['otp_expiry'], $existing['passcode']);
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Login successful',
                'data' => $existing
            ]);
        }

        $last = $userModel->select('id_card')->orderBy('id', 'DESC')->first();
        $next = $last ? ((int)str_replace('STD', '', $last['id_card']) + 1) : 1;
        $idCard = 'STD' . str_pad($next, 4, '0', STR_PAD_LEFT);

        $newUser = [
            'name'         => $name,
            'email'        => $email,
            'id_card'      => $idCard,
            'google_photo' => $photo,
            'password'     => password_hash(uniqid('', true), PASSWORD_DEFAULT),
            'role'         => 'user'
        ];

        $userModel->insert($newUser);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Signup successful',
            'data' => [
                'id'      => $userModel->getInsertID(),
                'name'    => $name,
                'email'   => $email,
                'id_card' => $idCard,
                'photo'   => $photo
            ]
        ]);
    }

    public function update_passcode()
    {
        $input = $this->request->getJSON(true);
        $userId = $input['id'] ?? null;
        $newPasscode = $input['passcode'] ?? null;

        if (!$userId || !$newPasscode) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'User ID and new passcode are required',
                'data' => null
            ]);
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => false,
                'message' => 'User not found',
                'data' => null
            ]);
        }

        // Store hashed passcode (do not return it)
        $userModel->update($userId, ['passcode' => password_hash($newPasscode, PASSWORD_DEFAULT)]);

        return $this->response->setStatusCode(200)->setJSON([
            'status' => true,
            'message' => 'Passcode updated successfully',
            'data' => [
                'id' => $userId,
                'name' => $user['name'] ?? null,
                'email' => $user['email'] ?? null
            ]
        ]);
    }

    public function verifyPayment()
    {
        $session = session();

        $booking = $session->get('booking_summary');
        $name    = $session->get('name');

        $input = $this->request->getJSON(true);

        if (!$booking || !$name) {
            if (!$input) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Session expired and no input data received.',
                ]);
            }

            $booking = [
                'date'   => $input['selected_date'] ?? null,
                'court'  => $input['selected_court'] ?? null,
                'slots'  => $input['selected_slots'] ?? [],
                'amount' => floatval($input['total_amount'] ?? 0),
            ];
            $name = $input['booked_by'] ?? 'Unknown';
        }

        if (empty($booking['date']) || empty($booking['slots'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid or incomplete booking data.',
            ]);
        }

        $paymentId  = $input['razorpay_payment_id'] ?? null;
        $onlinePaid = floatval($input['amount_paid'] ?? 0);
        $cashPaid   = floatval($input['cash_amount'] ?? 0);

        $model = new \App\Models\BookingModel();
        $now   = date('Y-m-d H:i:s');
        $txnId = $paymentId ?: 'CASH-' . time();

        $insertData = [
            'transaction_id'      => $txnId,
            'razorpay_payment_id' => $paymentId ?? null,
            'selected_date'       => $booking['date'],
            'slots'               => json_encode($booking['slots']),
            'amount'              => $booking['amount'],
            'booked_by'           => $name,
            'online_paid'         => $onlinePaid,
            'cash_pending'        => $cashPaid,
            'status'              => ($onlinePaid > 0 && $cashPaid > 0) ? 'partial' : 'full',
            'created_at'          => $now,
        ];

        if (!empty($booking['court'])) {
            $insertData['court_name'] = $booking['court'];
        }

        if (!$model->insert($insertData)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to store booking. DB error.',
                'errors'  => $model->errors(),
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Payment successfully',
        ]);
    }

    public function edit_registration($id)
    {
        $userModel = new UserModel();

        $user = $userModel->find($id);

        if (!$user) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'User not found',
                'data'    => null
            ]);
        }

        unset($user['password'], $user['reset_otp'], $user['otp_expiry'], $user['passcode']);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'User data fetched successfully',
            'data'    => $user
        ]);
    }

    public function update_registration($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'User not found',
                'data'    => null
            ]);
        }

        $input = $this->request->getPost();

        $requiredFields = ['name', 'phone', 'email'];
        foreach ($requiredFields as $field) {
            if (empty($input[$field])) {
                return $this->response->setJSON([
                    'status'  => false,
                    'message' => "Missing or empty field: $field",
                    'data'    => null
                ]);
            }
        }

        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Invalid email format',
                'data'    => null
            ]);
        }

        $existing = $userModel->where('email', $input['email'])
                              ->where('id !=', $id)
                              ->first();

        if ($existing) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Email already in use by another user',
                'data'    => null
            ]);
        }

        $data = [
            'name'           => $input['name'],
            'phone'          => $input['phone'],
            'email'          => $input['email'],
            'dob'            => $input['dob'] ?? $user['dob'],
            'gender'         => $input['gender'] ?? $user['gender'],
            'blood_group'    => $input['blood_group'] ?? $user['blood_group'],
            'parent_contact' => $input['parent_contact'] ?? $user['parent_contact'],
            'passcode'       => isset($input['passcode']) ? password_hash($input['passcode'], PASSWORD_DEFAULT) : $user['passcode'],
        ];

        if (!empty($input['password']) && !empty($input['confirmPassword'])) {
            if ($input['password'] !== $input['confirmPassword']) {
                return $this->response->setJSON([
                    'status'  => false,
                    'message' => 'Password and Confirm Password do not match',
                    'data'    => null
                ]);
            }
            $data['password'] = password_hash($input['password'], PASSWORD_DEFAULT);
        }

        $photo = $this->request->getFile('student_photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {

            if (!empty($user['student_photo']) && file_exists(FCPATH . 'uploads/students/' . $user['student_photo'])) {
                @unlink(FCPATH . 'uploads/students/' . $user['student_photo']);
            }

            $uploadPath = FCPATH . 'uploads/students/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $newName = $photo->getRandomName();
            $photo->move($uploadPath, $newName);
            @chmod($uploadPath . $newName, 0644);
            $data['student_photo'] = $newName;
        }

        if ($userModel->update($id, $data)) {
            return $this->response->setJSON([
                'status'  => true,
                'message' => 'User updated successfully',
                'data'    => [
                    'id'      => $id,
                    'name'    => $data['name'],
                    'email'   => $data['email'],
                    'photo'   => !empty($data['student_photo'])
                                    ? base_url('uploads/students/' . $data['student_photo'])
                                    : base_url('uploads/students/' . $user['student_photo'])
                ]
            ]);
        } else {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Failed to update user',
                'data'    => null
            ]);
        }
    }

    public function forgotPassword()
    {
        $input = $this->request->getJSON(true);

        if (empty($input['email'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Email is required'
            ]);
        }

        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Email not registered'
            ]);
        }

        // Generate OTP
        $otp = rand(100000, 999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        // Store OTP in users table (do not return it in API response)
        $userModel->update($user['id'], [
            'reset_otp' => $otp,
            'otp_expiry' => $expiry
        ]);

        // Send Email
        $subject = "Your Password Reset OTP";
        $message = "
            <h2>Your OTP Code</h2>
            <p><strong>$otp</strong></p>
            <p>This OTP is valid for 10 minutes.</p>
        ";

        $emailService = \Config\Services::email();
        $emailService->setTo($email);
        $emailService->setFrom('support@nahatasports.com', 'Nahata Sports');
        $emailService->setSubject($subject);
        $emailService->setMessage($message);
        $emailService->send();

        return $this->response->setJSON([
            'status' => true,
            'message' => 'OTP sent to your email'
        ]);
    }

    public function verifyOtp()
    {
        $input = $this->request->getJSON(true);

        if (empty($input['email']) || empty($input['otp'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Email and OTP are required'
            ]);
        }

        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $otp   = $input['otp'];

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        if (!$user['reset_otp']) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'OTP not generated'
            ]);
        }

        if ($user['reset_otp'] != $otp) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid OTP'
            ]);
        }

        if (strtotime($user['otp_expiry']) < time()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'OTP expired'
            ]);
        }

        // Optionally revoke OTP after successful verification
        $userModel->update($user['id'], ['reset_otp' => null, 'otp_expiry' => null]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'OTP verified successfully'
        ]);
    }

    public function resetPassword()
    {
        $input = $this->request->getJSON(true);

        if (empty($input['email']) || empty($input['new_password'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Email and new password are required'
            ]);
        }

        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $newPass = password_hash($input['new_password'], PASSWORD_DEFAULT);

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (!$user) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'User not found'
            ]);
        }

        $userModel->update($user['id'], [
            'password'   => $newPass,
            'reset_otp'  => null,
            'otp_expiry' => null
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Password reset successfully'
        ]);
    }

    /**
     * Save a base64-encoded image safely:
     * - Validate and decode
     * - Rebuild the image using GD to strip any embedded payload
     * - Save with safe permissions
     */
    protected function saveBase64Image($base64)
    {
        // Reject very large payloads quickly
        if (strlen($base64) > ($this->maxImageSize * 2)) { // base64 is ~1.33x, be generous
            return ['success' => false, 'message' => 'Image exceeds size limit'];
        }

        // If data URI, strip header
        if (preg_match('#^data:image/([a-zA-Z]+);base64,#', $base64, $m)) {
            $ext = strtolower($m[1]);
            $base64 = substr($base64, strpos($base64, ',') + 1);
        } else {
            $ext = null;
        }

        $decoded = base64_decode($base64, true);
        if ($decoded === false) {
            return ['success' => false, 'message' => 'Invalid base64 data'];
        }

        // Size check
        if (strlen($decoded) > $this->maxImageSize) {
            return ['success' => false, 'message' => 'Decoded image exceeds size limit'];
        }

        // Use finfo to detect MIME
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_buffer($finfo, $decoded);
        finfo_close($finfo);

        $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/gif' => 'gif'];
        if (!isset($allowed[$mime])) {
            return ['success' => false, 'message' => 'Unsupported image type'];
        }

        $ext = $allowed[$mime];

        $img = @imagecreatefromstring($decoded);
        if ($img === false) {
            return ['success' => false, 'message' => 'Corrupt or unsupported image'];
        }

        $uploadPath = FCPATH . 'uploads/students/';
        if (!is_dir($uploadPath)) {
            if (!mkdir($uploadPath, 0755, true) && !is_dir($uploadPath)) {
                return ['success' => false, 'message' => 'Unable to create upload directory'];
            }
        }

        $filename = uniqid('student_', true) . '.' . $ext;
        $target = $uploadPath . $filename;

        $saved = false;
        if ($ext === 'png') $saved = imagepng($img, $target);
        elseif ($ext === 'jpg') $saved = imagejpeg($img, $target, 90);
        else $saved = imagegif($img, $target);

        imagedestroy($img);

        if (!$saved) {
            return ['success' => false, 'message' => 'Failed to write image'];
        }

        @chmod($target, 0644);

        // Prevent execution by ensuring no .php allowed extension and correct permissions
        return ['success' => true, 'filename' => $filename];
    }
}
