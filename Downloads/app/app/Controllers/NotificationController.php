<?php

namespace App\Controllers;

use App\Models\NotificationModel;
use Google\Client;

class NotificationController extends BaseController
{
    private $serviceAccountPath = WRITEPATH . 'keys/nahatasportsapp-firebase-adminsdk-fbsvc-08411409c4.json';
    private $projectId = 'nahatasportsapp';

    // Safe allowed image types
    private $allowedImageTypes = ['image/png', 'image/jpeg', 'image/jpg'];
    private $maxImageSize = 3 * 1024 * 1024; // 3MB max

    /** List Notifications */
    public function index()
    {
        $notificationModel = new NotificationModel();

        $notifications = $notificationModel->orderBy('created_at', 'DESC')->paginate(10);
        $pager = $notificationModel->pager;

        return view('admin/send_notification', [
            'notifications' => $notifications,
            'pager' => $pager
        ]);
    }

    /** Admin Send Notification */
    public function send()
    {
        helper(['form', 'url']);

        $title = $this->request->getPost('title');
        $body  = $this->request->getPost('body');
        $token = $this->request->getPost('token');
        $imagePath = null;

        // Secure Image Upload
        $imageFile = $this->request->getFile('image');

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {

            if (!in_array($imageFile->getMimeType(), $this->allowedImageTypes)) {
                return redirect()->back()->with('error', 'Invalid image type! Only PNG/JPG allowed.');
            }

            if ($imageFile->getSize() > $this->maxImageSize) {
                return redirect()->back()->with('error', 'Image size too large.');
            }

            $newName = $imageFile->getRandomName();
            $imageFile->move(FCPATH . 'uploads/notifications', $newName);
            chmod(FCPATH . 'uploads/notifications/' . $newName, 0644);

            $imagePath = base_url('uploads/notifications/' . $newName);
        }

        // Firebase Auth
        $client = new Client();
        $client->setAuthConfig($this->serviceAccountPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $tokenData = $client->fetchAccessTokenWithAssertion();

        if (!isset($tokenData['access_token'])) {
            return redirect()->back()->with('error', 'Firebase authentication failed.');
        }

        $accessToken = $tokenData['access_token'];

        // Build Notification Payload
        $message = [
            'notification' => [
                'title' => $title,
                'body'  => $body,
                'image' => $imagePath
            ],
            'data' => [
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                'image' => $imagePath ?? ''
            ]
        ];

        $message[$token ? 'token' : 'topic'] = $token ?: 'all';

        $payload = ['message' => $message];

        // Send to FCM
        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        $response = $this->sendFCMRequest($url, $accessToken, $payload);

        $status = isset($response['name']) ? 'sent' : 'failed';

        // Log Notification
        $notificationModel = new NotificationModel();
        $notificationModel->insert([
            'title'      => $title,
            'body'       => $body,
            'image'      => $imagePath,
            'sent_to'    => $token ?: 'topic_all',
            'status'     => $status,
            'response'   => json_encode($response),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Notification processed!');
    }

    /** API Send Notification (for app) */
    public function apiSend()
    {
        $input = $this->request->getJSON(true);

        $title = $input['title'] ?? null;
        $body  = $input['body'] ?? null;
        $token = $input['token'] ?? null;
        $image = $input['image'] ?? null;

        if (!$title || !$body) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Title and body are required'
            ]);
        }

        // Validate image URL (prevents malicious "javascript:" schemes)
        if ($image && !filter_var($image, FILTER_VALIDATE_URL)) {
            $image = null;
        }

        // Firebase Auth
        $client = new Client();
        $client->setAuthConfig($this->serviceAccountPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $tokenData = $client->fetchAccessTokenWithAssertion();

        if (!isset($tokenData['access_token'])) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Firebase authentication failed'
            ]);
        }

        $accessToken = $tokenData['access_token'];

        // Build FCM payload
        $message = [
            'notification' => [
                'title' => $title,
                'body'  => $body,
                'image' => $image
            ],
            'data' => [
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                'screen' => 'notifications',
                'title' => $title,
                'body'  => $body,
                'image' => $image
            ],
            'android' => [
                'priority' => 'high',
                'notification' => [
                    'sound' => 'default'
                ]
            ],
            'apns' => [
                'headers' => ['apns-priority' => '10'],
                'payload' => [
                    'aps' => [
                        'sound' => 'default',
                        'content-available' => 1
                    ]
                ]
            ]
        ];

        // Target (token or topic)
        $message[$token ? 'token' : 'topic'] = $token ?: 'all';

        $payload = ['message' => $message];

        // Send notification
        $response = $this->sendFCMRequest(
            "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send",
            $accessToken,
            $payload
        );

        $status = isset($response['name']) ? 'sent' : 'failed';

        // Log entry
        $notificationModel = new NotificationModel();
        $notificationModel->insert([
            'title'      => $title,
            'body'       => $body,
            'image'      => $image,
            'sent_to'    => $token ?: 'topic_all',
            'status'     => $status,
            'response'   => json_encode($response),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON([
            'status' => $status,
            'message' => $status === 'sent'
                        ? 'Notification sent!'
                        : 'Failed to send notification',
            'firebase_response' => $response
        ]);
    }

    /** Reusable CURL wrapper */
    private function sendFCMRequest($url, $accessToken, $payload)
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 15
        ]);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            return ['error' => curl_error($ch)];
        }

        curl_close($ch);

        return json_decode($result, true);
    }
}
