<?php
namespace App\Controllers;

use App\Models\SportModel;

class Sports extends BaseController
{
        public function sport()
    {
        $model = new \App\Models\SportModel();

        $data['sports'] = $model->findAll();

        return view('Sport/sport', $data);
    }

    public function add_sport()
    {
        return view('Sport/add_sport');
    }

    // public function save_sport()
    // {
    //     $model = new SportModel();  

    //     $imageFile = $this->request->getFile('image');

    //     if ($imageFile->isValid() && !$imageFile->hasMoved()) {
    //         // Give it a random name
    //         $imageName = $imageFile->getRandomName();
    //         // Move it to public/uploads (create this folder!)
    //         $imageFile->move('uploads', $imageName);
    //     } else {
    //         $imageName = null; // Or handle error
    //     }

    //     $data = [
    //         'sport_name' => $this->request->getPost('sport_name'),
    //         'ground'     => $this->request->getPost('ground'),
    //         'image'      => $imageName,
    //     ];

    //     $model->insert($data);

    //     return redirect()->back()->with('success', 'Sport saved successfully!');
    // }

    public function save_sport()
{
    $model = new SportModel();  

    $imageFile = $this->request->getFile('image');

    if ($imageFile->isValid() && !$imageFile->hasMoved()) {
        // Give it a random name
        $imageName = $imageFile->getRandomName();
        
        // Make sure the folder exists
        if (!is_dir('uploads/sports')) {
            mkdir('uploads/sports', 0777, true);
        }

        // Move the image into the sports folder
        $imageFile->move('uploads/sports', $imageName);
    } else {
        $imageName = null; // Or handle error
    }

    $data = [
        'sport_name' => $this->request->getPost('sport_name'),
        'ground'     => $this->request->getPost('ground'),
        'image'      => $imageName,
    ];

    $model->insert($data);

    return redirect()->back()->with('success', 'Sport saved successfully!');
}


    public function edit_sport($id)
{
    $model = new \App\Models\SportModel();

    $data['sport'] = $model->find($id);

    if (!$data['sport']) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Sport with ID $id not found");
    }

    return view('Sport/edit_sport', $data);
}
public function update_sport($id)
{
    $model = new \App\Models\SportModel();

    $sport = $model->find($id);
    if (!$sport) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Sport with ID $id not found");
    }

    $data = [
        'sport_name' => $this->request->getPost('sport_name'),
        'ground'     => $this->request->getPost('ground'),
    ];

    $model->update($id, $data);

    return redirect()->to('/sport')->with('success', 'Sport updated successfully!');
}

public function delete_sport($id)
{
    $model = new \App\Models\SportModel();

    $sport = $model->find($id);

    if (!$sport) {
        return redirect()->back()->with('error', 'Sport not found.');
    }

    // If you have an image, delete it from the server
    if (!empty($sport['image']) && file_exists(ROOTPATH . 'public/uploads/sports/' . $sport['image'])) {
        unlink(ROOTPATH . 'public/uploads/sports/' . $sport['image']);
    }

    // Delete the record from DB
    $model->delete($id);

    return redirect()->to('/sport')->with('success', 'Sport deleted successfully!');
}



}