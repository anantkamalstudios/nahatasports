<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class Contactus extends BaseController
{
    public function contactus()
    {
        $contactModel = new ContactModel();
        $data['contacts'] = $contactModel->orderBy('created_at', 'DESC')->findAll();

        return view('admin/contactus', $data);
    }
}