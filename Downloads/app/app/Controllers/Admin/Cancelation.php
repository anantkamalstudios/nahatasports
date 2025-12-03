<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CancelationPolicyModel;

class Cancelation extends BaseController
{
    public function cancelation_policy()
    {

        $model = new CancelationPolicyModel();
        $data['cancelation_policy'] = $model->findAll();
        return view('admin/cancelation_policy', $data);
    }

    public function add_cancelation_policy()
    {
        return view('admin/add_cancelation_policy');
    }

    public function save_cancelation_policy()
    {
        $model = new CancelationPolicyModel();
        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description')
        ];
        $model->insert($data);
        return redirect()->to('/cancelation_policy')->with('success', 'Cancellation Policy added successfully.');
    }

    public function edit_cancelation_policy($id)
{
    $model = new CancelationPolicyModel();
    $data['cancelation_policy'] = $model->find($id);

    return view('admin/edit_cancelation_policy', $data);
}
    public function update_cancelation_policy($id)
{
    $model = new CancelationPolicyModel();
    $data = [
        'title' => $this->request->getPost('title'),
        'description' => $this->request->getPost('description')
    ];
    $model->update($id, $data);
    return redirect()->to('/cancelation_policy')->with('success', 'Cancellation Policy updated successfully.');
}

    public function delete_cancelation_policy($id)
    {
        $model = new CancelationPolicyModel();
        $model->delete($id);
        return redirect()->to('/cancelation_policy')->with('success', 'Cancellation Policy deleted successfully.');
    }
}