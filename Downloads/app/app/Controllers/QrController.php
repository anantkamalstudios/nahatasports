<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\QrModel;

class QrController extends Controller
{
    public function index()
    {
        $qrModel = new QrModel();
        $qrs = $qrModel->orderBy('created_at', 'DESC')->findAll();

        return view('admin/create_qr', [
            'qrs' => $qrs
        ]);
    }

    // public function generate()
    // {
    //     $links   = $this->request->getPost('links') ?? [];
    //     $details = $this->request->getPost('details') ?? '';

    //     if (!is_array($links)) {
    //         $links = json_decode($links, true) ?: [];
    //     }

    //     $qrModel = new QrModel();

    //     // Insert record first
    //     $qrModel->insert([
    //         'links'      => json_encode($links),
    //         'details'    => $details,
    //         'created_at' => date('Y-m-d H:i:s')
    //     ]);
    //     $id = $qrModel->getInsertID();

    //     // ✅ Build QR link dynamically (based on current domain)
    //     $request = \Config\Services::request();
    //     $scheme  = $request->getServer('HTTPS') === 'on' ? 'https' : 'http';
    //     $host    = $request->getServer('HTTP_HOST');
    //     $qrLink  = $scheme . '://' . $host . "/qr/page/$id";
        
    //     // Generate QR with QuickChart
    //     $qrUrl = 'https://quickchart.io/qr'
    //         . '?text=' . urlencode($qrLink)
    //         . '&size=300&margin=5&format=png';

    //     // Save QR image
    //     $savePath = FCPATH . "uploads/qr_for_share/";
    //     if (!is_dir($savePath)) {
    //         mkdir($savePath, 0777, true);
    //     }
    //     $filename = "qr_$id.png";
    //     $filePath = $savePath . $filename;

    //     file_put_contents($filePath, file_get_contents($qrUrl));

    //     // Public URL
    //     $qrImageUrl = base_url("uploads/qr_for_share/" . $filename);

    //     // Update record
    //     $qrModel->update($id, ['qr_url' => $qrImageUrl]);

    //     return view('admin/show_qr', [
    //         'qr'   => $qrImageUrl,
    //         'link' => $qrLink
    //     ]);
    // }
    
    public function generate()
    {
        $links   = $this->request->getPost('links') ?? [];
        $details = $this->request->getPost('details') ?? '';
    
        if (!is_array($links)) {
            $links = json_decode($links, true) ?: [];
        }
    
        $qrModel = new QrModel();
    
        // Insert first (without QR)
        $qrModel->insert([
            'links'      => json_encode($links),
            'details'    => $details,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $id = $qrModel->getInsertID();
    
        // ✅ Build dynamic page URL
        $request = \Config\Services::request();
        $scheme  = $request->getServer('HTTPS') === 'on' ? 'https' : 'http';
        $host    = $request->getServer('HTTP_HOST');
        $qrPageUrl = $scheme . '://' . $host . "/qr/page/$id";
        // print_r($qrPageUrl);die;
        // ✅ Generate QR image (points to $qrPageUrl)
        $qrUrl = 'https://quickchart.io/qr'
            . '?text=' . urlencode($qrPageUrl)
            . '&size=300&margin=5&format=png';
    
        // Save QR image locally
        $savePath = FCPATH . "uploads/qr_for_share/";
        if (!is_dir($savePath)) {
            mkdir($savePath, 0777, true);
        }
        $filename = "qr_$id.png";
        $filePath = $savePath . $filename;
        file_put_contents($filePath, file_get_contents($qrUrl));
    
        // Public QR Image URL
        $qrImageUrl = base_url("uploads/qr_for_share/" . $filename);
    
        // ✅ Update DB with QR image & page link
        $qrModel->update($id, [
            'qr_url'       => $qrImageUrl,
            'qr_page_url'  => $qrPageUrl
        ]);
    
        return view('admin/show_qr', [
            'qr'        => $qrImageUrl,
            'link'      => $qrPageUrl
        ]);
    }


    public function view($id)
    {
        $qrModel = new QrModel();
        $qr = $qrModel->find($id);

        if (!$qr) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('QR not found');
        }

        return view('admin/qr_view', [
            'links'   => json_decode($qr['links'], true) ?? [],
            'details' => $qr['details'] ?? '',
            'qr'      => $qr['qr_url'] ?? null
        ]);
    }

    public function edit($id)
    {
        $qrModel = new QrModel();
        $qr = $qrModel->find($id);

        if (!$qr) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('QR not found');
        }

        return view('admin/edit_qr', [
            'id'      => $id,
            'links'   => json_decode($qr['links'], true) ?? [],
            'details' => $qr['details'] ?? '',
            'qr'      => $qr['qr_url'] ?? null
        ]);
    }

    public function update($id)
    {
        $qrModel = new QrModel();
        $links   = $this->request->getPost('links') ?? [];
        $details = $this->request->getPost('details') ?? '';

        if (!is_array($links)) {
            $links = json_decode($links, true) ?: [];
        }

        $qrModel->update($id, [
            'links'   => json_encode($links),
            'details' => $details
        ]);

        return redirect()->to(base_url("qr/view/$id"));
    }

    // ✅ Public page when QR is scanned
    public function page($id)
    {
        $qrModel = new QrModel();
        $qr = $qrModel->find($id);

        if (!$qr) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('QR not found');
        }

        $links = json_decode($qr['links'], true) ?? [];

        return view('admin/qr_page', [
            'details' => $qr['details'] ?? '',
            'links'   => $links
        ]);
    }
}
