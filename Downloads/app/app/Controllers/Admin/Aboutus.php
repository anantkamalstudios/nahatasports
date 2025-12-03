<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AboutusModel;

class Aboutus extends BaseController
{
    public function aboutus()
    {
        
        $model = new AboutusModel();
        $data['aboutus'] = $model->findAll();
        return view('admin/aboutus', $data);
    }

    public function add_aboutus()
    {
        return view('admin/add_aboutus');
    }

    public function save_aboutus()
{
    $model = new AboutusModel();

    // Get POST data
    $title = $this->request->getPost('title');
    $sinhagad_description = $this->request->getPost('sinhagad_description');
    $gangadham_description = $this->request->getPost('gangadham_description');

    // Handle file uploads
    $sinhagad_image = $this->request->getFile('sinhagad_image');
    $gangadham_image = $this->request->getFile('gangadham_image');

    // Initialize image paths
    $sinhagad_image_name = null;
    $gangadham_image_name = null;

    if ($sinhagad_image && $sinhagad_image->isValid()) {
        $sinhagad_image_name = $sinhagad_image->getRandomName();
        $sinhagad_image->move('uploads/aboutus', $sinhagad_image_name);
    }

    if ($gangadham_image && $gangadham_image->isValid()) {
        $gangadham_image_name = $gangadham_image->getRandomName();
        $gangadham_image->move('uploads/aboutus', $gangadham_image_name);
    }

    // Prepare data to insert
    $data = [
        'title' => $title,
        'sinhagad_description' => $sinhagad_description,
        'sinhagad_image' => $sinhagad_image_name,
        'gangadham_description' => $gangadham_description,
        'gangadham_image' => $gangadham_image_name,
    ];

    $model->insert($data);

    return redirect()->to('/aboutus')->with('success', 'About Us content added successfully.');
}

    public function edit_aboutus($id)
    {
        $model = new AboutusModel();
        $data['aboutus'] = $model->find($id);

        return view('admin/edit_aboutus', $data);
    }

 public function update_aboutus($id)
{
    $model = new AboutusModel();

    $title = $this->request->getPost('title');
    $sinhagad_description = $this->request->getPost('sinhagad_description');
    $gangadham_description = $this->request->getPost('gangadham_description');

    $data = [
        'title' => $title,
        'sinhagad_description' => $sinhagad_description,
        'gangadham_description' => $gangadham_description,
    ];

    // Handle new images if uploaded
    $sinhagad_image = $this->request->getFile('sinhagad_image');
    if ($sinhagad_image && $sinhagad_image->isValid()) {
        $sinhagad_image_name = $sinhagad_image->getRandomName();
        $sinhagad_image->move('uploads/aboutus', $sinhagad_image_name);
        $data['sinhagad_image'] = $sinhagad_image_name;
    }

    $gangadham_image = $this->request->getFile('gangadham_image');
    if ($gangadham_image && $gangadham_image->isValid()) {
        $gangadham_image_name = $gangadham_image->getRandomName();
        $gangadham_image->move('uploads/aboutus', $gangadham_image_name);
        $data['gangadham_image'] = $gangadham_image_name;
    }

    $model->update($id, $data);

    return redirect()->to('/aboutus')->with('success', 'About Us content updated successfully.');
}

    public function delete_aboutus($id)
    {
        $model = new AboutusModel();
        $model->delete($id);
        return redirect()->to('/aboutus')->with('success', 'About Us content deleted successfully.');
    }
}