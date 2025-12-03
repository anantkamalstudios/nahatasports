<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DisclaimerModel;

class Disclaimer extends BaseController
{
    public function disclaimer()
    {

        $model = new DisclaimerModel();
        $data['disclaimer'] = $model->findAll();
        return view('admin/disclaimer', $data);
    }

    public function add_disclaimer()
    {
        return view('admin/add_disclaimer');
    }

    public function save_disclaimer()
    {
        $model = new DisclaimerModel();
        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description')
        ];
        $model->insert($data);
        return redirect()->to('/disclaimer')->with('success', 'Cancellation Policy added successfully.');
    }

    public function edit_disclaimer($id)
{
    $model = new DisclaimerModel();
    $data['disclaimer'] = $model->find($id);

    return view('admin/edit_disclaimer', $data);
}
    public function update_disclaimer($id)
{
    $model = new DisclaimerModel();
    $data = [
        'title' => $this->request->getPost('title'),
        'description' => $this->request->getPost('description')
    ];
    $model->update($id, $data);
    return redirect()->to('/disclaimer')->with('success', 'Cancellation Policy updated successfully.');
}

    public function delete_disclaimer($id)
    {
        $model = new DisclaimerModel();
        $model->delete($id);
        return redirect()->to('/disclaimer')->with('success', 'Cancellation Policy deleted successfully.');
    }
}