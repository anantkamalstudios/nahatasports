<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EquipmentModel;

class Equipment extends BaseController
{
    public function equipment()
    {
        $model = new EquipmentModel();
        $data['equipment'] = $model->findAll();
        return view('admin/equipment', $data);
    }

    public function add_equipment()
    {
        return view('admin/add_equipment');
    }

   public function save_equipment()
{
    $model = new EquipmentModel();

    $image = $this->request->getFile('image');
    $name = $this->request->getPost('name');
    $price = $this->request->getPost('price');

    if ($image && $image->isValid() && !$image->hasMoved()) {
        // Move the image to 'uploads/equipment' folder
        $newName = $image->getRandomName();
        $image->move('uploads/equipment/', $newName);

        $model->save([
            'image' => 'uploads/equipment/' . $newName,  // Store relative path
            'name'  => $name,
            'price' => $price,
        ]);

        return redirect()->to('/equipment')->with('success', 'Equipment added successfully!');
    }

    return redirect()->back()->with('error', 'Image upload failed!');
}


    public function edit_equipment($id)
    {
        $model = new EquipmentModel();
        $data['equipment'] = $model->find($id);

        if (!$data['equipment']) {
            return redirect()->to('/equipment')->with('error', 'Equipment not found.');
        }

        return view('admin/edit_equipment', $data);
    }

    public function update_equipment($id)
{
    $model = new EquipmentModel();
    $equipment = $model->find($id);

    if (!$equipment) {
        return redirect()->to('/equipment')->with('error', 'Equipment not found.');
    }

    $imageFile = $this->request->getFile('image');

    if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
        // Delete old image file if exists (path relative to public)
        if (!empty($equipment['image']) && file_exists(FCPATH . $equipment['image'])) {
            unlink(FCPATH . $equipment['image']);
        }

        $newName = $imageFile->getRandomName();
        // Move uploaded file to public/uploads/equipment/
        $imageFile->move(FCPATH . 'uploads/equipment/', $newName);
        $imageName = 'uploads/equipment/' . $newName;
    } else {
        $imageName = $equipment['image'];
    }

    $data = [
        'image' => $imageName,
        'name'  => $this->request->getPost('name'),
        'price' => $this->request->getPost('price'),
    ];

    $model->update($id, $data);

    return redirect()->to('/equipment')->with('success', 'Equipment updated successfully.');
}


    public function delete_equipment($id)
    {
        $model = new EquipmentModel();
        $equipment = $model->find($id);

        if ($equipment) {
            // Delete image file from server
            if (!empty($equipment['image']) && file_exists(WRITEPATH . 'uploads/' . $equipment['image'])) {
                unlink(WRITEPATH . 'uploads/' . $equipment['image']);
            }

            $model->delete($id);
            return redirect()->to('/equipment')->with('success', 'Equipment deleted successfully.');
        } else {
            return redirect()->to('/equipment')->with('error', 'Equipment not found.');
        }
    }
}