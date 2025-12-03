<?php namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\VisitorPassModel;
use Dompdf\Dompdf;

class VisitorPassApiController extends BaseController
{
    // -----------------------------------------
    // 1️⃣ LIST ALL VISITOR PASSES (GET)
    // -----------------------------------------
    public function index()
    {
        $model = new VisitorPassModel();
        $data = $model->orderBy('id', 'DESC')->findAll();

        return $this->response->setJSON([
            'status' => true,
            'count'  => count($data),
            'data'   => $data
        ]);
    }



 public function create()
{
    // Accept both JSON & form-data
    $data = $this->request->getJSON(true);
    if (!$data) {
        $data = $this->request->getVar(); // fixes purpose empty issue
    }

    if (empty($data['visitor_name']) || empty($data['phone']) || empty($data['purpose'])) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'visitor_name, phone and purpose are required'
        ]);
    }

    $model = new VisitorPassModel();

    $insertId = $model->insert([
        'visitor_name' => $data['visitor_name'],
        'phone'        => $data['phone'],
        'purpose'      => $data['purpose'],   // NOW WORKS
        'generated_by' => $data['generated_by'] ?? null,
    ]);

    $pass = $model->find($insertId);

    // QR generate
    $qrString = "Visitor Pass\nName: ".$pass['visitor_name']."\nPhone: ".$pass['phone']."\nPurpose: ".$pass['purpose']."\nDate: ".$pass['created_at'];

    $qrUrl = "https://quickchart.io/qr?text=" . urlencode($qrString) . "&size=250";
    $qrFile = "visitor_pass_{$insertId}.png";

    if (!is_dir(FCPATH."uploads/qrcodes")) {
        mkdir(FCPATH."uploads/qrcodes", 0777, true);
    }

    file_put_contents(FCPATH."uploads/qrcodes/".$qrFile, file_get_contents($qrUrl));

    $model->update($insertId, ['qr_code' => "uploads/qrcodes/".$qrFile]);

    return $this->response->setJSON([
        'status' => true,
        'message' => 'Visitor pass created successfully',
        'data' => $model->find($insertId)
    ]);
}





    // -----------------------------------------
    // 3️⃣ SHOW SINGLE PASS (GET)
    // -----------------------------------------
    public function show($id)
    {
        $model = new VisitorPassModel();
        $pass = $model->find($id);

        if (!$pass) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Visitor pass not found.'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $pass
        ]);
    }



    // -----------------------------------------
    // 4️⃣ DOWNLOAD PDF (GET)
    // -----------------------------------------
    public function downloadPdf($id)
    {
        $model = new VisitorPassModel();
        $pass = $model->find($id);

        if (!$pass) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Visitor pass not found.'
            ]);
        }

        // Render HTML
        $html = view('admin/security/visitor_pass_pdf', ['pass' => $pass]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Show PDF in browser
        $dompdf->stream("visitor_pass_{$id}.pdf", ["Attachment" => false]);
    }
}
