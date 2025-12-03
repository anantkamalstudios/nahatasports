<?php namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AboutUsCenterModel;

class AboutUsController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new AboutUsCenterModel();
    }

    // List all centers
    public function index()
    {
        $data['centers'] = $this->model->findAll();
        return view('cms/about_us_list', $data);
    }

    
    // Show form for adding/editing
    public function form($id = null)
    {
        $data['center'] = $id ? $this->model->find($id) : null;
        return view('cms/about_us_form', $data);
    }

    public function save()
    {
        $id = $this->request->getPost('id'); // null for new
        $file = $this->request->getFile('image');
        $imageName = $id ? $this->model->find($id)['image'] ?? null : null;
    
        // 1️⃣ Define folder inside public/uploads
        $uploadPath = FCPATH . 'uploads/about_us/';
    
        // 2️⃣ Create folder if it doesn't exist
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true); // 0755 permissions and recursive creation
        }
    
        // 3️⃣ Move uploaded file to the folder
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName(); // avoid overwriting
            $file->move($uploadPath, $fileName);
            $imageName = 'uploads/about_us/' . $fileName;
        }
    
        // 4️⃣ Prepare data
        $data = [
            'center_name' => $this->request->getPost('center_name'),
            'sub_heading' => $this->request->getPost('sub_heading'),
            'description' => $this->request->getPost('description'),
            'image' => $imageName,
            'button_text' => $this->request->getPost('button_text') ?? 'Contact Us',
            'button_link' => $this->request->getPost('button_link') ?? 'contact'
        ];
    
        // 5️⃣ Insert or update
        if ($id) {
            $this->model->update($id, $data);
        } else {
            $this->model->insert($data);
        }
    
        return redirect()->to(base_url('about-us'))->with('success', 'Center saved successfully!');
    }

    // Delete center
    public function delete($id)
    {
        $center = $this->model->find($id);
        if($center && !empty($center['image']) && file_exists(FCPATH.$center['image'])){
            unlink(FCPATH.$center['image']);
        }

        $this->model->delete($id);
        return redirect()->to(base_url('about-us'))->with('success','Center deleted successfully!');
    }
}
