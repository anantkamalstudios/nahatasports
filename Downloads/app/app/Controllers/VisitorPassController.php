<?php namespace App\Controllers;

use App\Models\VisitorPassModel;
use Dompdf\Dompdf;   
use Dompdf\Options;

class VisitorPassController extends BaseController
{
    public function index()
    {
        $model = new VisitorPassModel();
        $passes = $model->orderBy('id', 'DESC')->findAll();
        return view('admin/security/visitor_pass', ['passes' => $passes]);
    }

    public function create()
    {
        return view('admin/security/visitor_pass_form');
    }

    public function store()
    {
        $session = session();
        $userId = $session->get('user_id'); 

        $model = new VisitorPassModel();
        $model->insert([
            'visitor_name' => $this->request->getPost('visitor_name'),
            'phone'        => $this->request->getPost('phone'),
            'purpose'      => $this->request->getPost('purpose'),
            'generated_by' => $userId,
        ]);

        $insertId = $model->getInsertID();
        $pass = $model->find($insertId);

        // Generate QR Data
        $qrData = "Visitor Pass\n"
            . "Name: {$pass['visitor_name']}\n"
            . "Phone: {$pass['phone']}\n"
            . "Purpose: {$pass['purpose']}\n"
            . "Date: {$pass['created_at']}";

        // Save QR
        $qrUrl = "https://quickchart.io/qr?text=" . urlencode($qrData) . "&size=250";
        $qrFileName = "visitor_pass_{$insertId}.png";
        $qrFilePath = FCPATH . "uploads/qrcodes/" . $qrFileName;

        if (!is_dir(FCPATH . "uploads/qrcodes")) {
            mkdir(FCPATH . "uploads/qrcodes", 0777, true);
        }

        file_put_contents($qrFilePath, file_get_contents($qrUrl));

        $model->update($insertId, ['qr_code' => "uploads/qrcodes/".$qrFileName]);

        return redirect()->to(base_url('visitor_pass/show/'.$insertId));
    }

    public function show($id)
    {
        $model = new VisitorPassModel();
        $pass = $model->find($id);

        if (!$pass) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/security/visitor_pass_show', ['pass' => $pass]);
    }

    public function downloadPdf($id)
    {
        require 'vendor/autoload.php';
        $model = new VisitorPassModel();
        $pass = $model->find($id);

        if (!$pass) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $html = view('admin/security/visitor_pass_pdf', ['pass' => $pass]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("visitor_pass_{$id}.pdf", ["Attachment" => false]);
    }
}
