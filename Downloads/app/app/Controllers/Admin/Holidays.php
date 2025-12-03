<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Holidaysmodel;

class Holidays extends BaseController
{
    public function holidays()
    {
        $model = new Holidaysmodel();
        $data['holidays'] = $model->findAll();
        return view('admin/holidays', $data);
    }

    public function add_holidays()
    {
        return view('admin/add_holidays');
    }

    public function save_holidays()
    {
        $model = new Holidaysmodel();

        $data = [
            'date'    => $this->request->getPost('date'),
            'purpose' => $this->request->getPost('purpose'),
            'coverup' => $this->request->getPost('coverup'),
        ];

        $model->insert($data);

        return redirect()->to('/holidays')->with('success', 'Holiday added successfully.');
    
    }

    public function edit_holidays($id)
    {
        $model = new Holidaysmodel();
        $data['holiday'] = $model->find($id);

        return view('admin/edit_holidays', $data);
    }

    public function update_holidays($id)
    {
        $model = new Holidaysmodel();

        $data = [
            'date'    => $this->request->getPost('date'),
            'purpose' => $this->request->getPost('purpose'),
            'coverup' => $this->request->getPost('coverup'),
        ];

        $model->update($id, $data);

        return redirect()->to('/holidays')->with('success', 'Holiday updated successfully.');
    }

    public function delete_holidays($id)
    {
        $model = new Holidaysmodel();
        $model->delete($id);

        return redirect()->to('/holidays')->with('success', 'Holiday deleted successfully.');
    }
}