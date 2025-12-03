<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TermsModel;

class Terms extends BaseController
{
    public function terms()
    {

        $model = new TermsModel();
        $data['terms'] = $model->findAll();
        return view('admin/terms', $data);
    }

    public function add_terms()
    {
        return view('admin/add_terms');
    }

    public function save_terms()
    {
        $model = new TermsModel();
        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description')
        ];
        $model->insert($data);
        return redirect()->to('/terms')->with('success', 'Cancellation Policy added successfully.');
    }

    public function edit_terms($id)
{
    $model = new TermsModel();
    $data['terms'] = $model->find($id);

    return view('admin/edit_terms', $data);
}
    public function update_terms($id)
{
    $model = new TermsModel();
    $data = [
        'title' => $this->request->getPost('title'),
        'description' => $this->request->getPost('description')
    ];
    $model->update($id, $data);
    return redirect()->to('/terms')->with('success', 'Cancellation Policy updated successfully.');
}

    public function delete_terms($id)
    {
        $model = new TermsModel();
        $model->delete($id);
        return redirect()->to('/terms')->with('success', 'Cancellation Policy deleted successfully.');
    }
}