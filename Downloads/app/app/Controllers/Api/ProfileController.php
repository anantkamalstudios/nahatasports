<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    /**
     * ✅ Get user profile by ID
     * GET /api/profile/{user_id}
     */
    public function index($userId = null)
    {
        $userModel = new UserModel();

        if (!$userId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'User ID is required.'
            ]);
        }

        $user = $userModel->find($userId);
        if (!$user) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'User not found.'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Profile fetched successfully.',
            'data' => $user
        ]);
    }

    /**
     * ✅ Update user profile
     * POST /api/profile/update
     * Body: {
     *   "user_id": 1,
     *   "name": "John",
     *   "email": "john@example.com",
     *   "phone": "9876543210",
     *   "current_password": "123456",
     *   "new_password": "654321",
     *   "confirm_password": "654321",
     *   "student_photo": "<base64 string>"
     * }
     */
    public function update()
    {
        helper(['form', 'filesystem']);

        $data = $this->request->getJSON(true);
        $userId = $data['user_id'] ?? null;

        if (!$userId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'User ID is required.'
            ]);
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (!$user) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'User not found.'
            ]);
        }

        // ------------------------------
        // Validate Inputs
        // ------------------------------
        $validationRules = [
            'name'  => 'required|min_length[3]',
            'phone' => 'required|numeric|min_length[10]',
            'email' => 'required|valid_email'
        ];

        if (!$this->validateData($data, $validationRules)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Validation failed.',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // ------------------------------
        // Handle Password Update
        // ------------------------------
        if (!empty($data['current_password']) || !empty($data['new_password'])) {
            if (empty($data['current_password']) || empty($data['new_password'])) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Both current and new password are required.'
                ]);
            }

            if (!password_verify($data['current_password'], $user['password'])) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Current password is incorrect.'
                ]);
            }

            if ($data['new_password'] !== ($data['confirm_password'] ?? '')) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Passwords do not match.'
                ]);
            }

            $data['password'] = password_hash($data['new_password'], PASSWORD_DEFAULT);
        }

        // ------------------------------
        // Handle Profile Image (Base64)
        // ------------------------------
        if (!empty($data['student_photo']) && str_starts_with($data['student_photo'], 'data:image/')) {
            $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $data['student_photo']);
            $decoded = base64_decode($base64);

            if ($decoded !== false) {
                $uploadPath = FCPATH . 'public/uploads/students/';
                if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);

                $fileName = 'student_' . $userId . '_' . time() . '.png';
                file_put_contents($uploadPath . $fileName, $decoded);

                // delete old photo
                if (!empty($user['student_photo']) && file_exists($uploadPath . $user['student_photo'])) {
                    unlink($uploadPath . $user['student_photo']);
                }

                $data['student_photo'] = $fileName;
            }
        }

        // ------------------------------
        // Update only changed fields
        // ------------------------------
        $allowedFields = ['name', 'email', 'phone', 'password', 'student_photo'];
        $updateData = [];

        foreach ($allowedFields as $field) {
            if (isset($data[$field]) && $data[$field] != $user[$field]) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'No changes detected.'
            ]);
        }

        $userModel->update($userId, $updateData);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Profile updated successfully.',
            'updated_fields' => $updateData
        ]);
    }
}
