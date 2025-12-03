<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;  
use App\Models\EnquiryModel;
use App\Models\CoachModel;
use App\Models\SportModel;
use App\Models\UserModel;

class Enquiry extends BaseController
{
    public function instantEnquiry($coach_id)
    {
        $session = session();
        $user_id = $session->get('user_id');

        if (!$user_id) {
            return redirect()->to('/login')->with('error', 'Please login first.');
        }

        $coachModel = new CoachModel();
        $coach = $coachModel->find($coach_id);

        if (!$coach) {
            return redirect()->back()->with('error', 'Coach not found.');
        }

        $sport_id = $coach['sport_id'];

        $enquiryModel = new EnquiryModel();

        $enquiryModel->insert([
            'user_id'    => $user_id,
            'coach_id'   => $coach_id,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/coach_list/' . $sport_id)->with('success', 'Your enquiry has been sent!');
    }



public function coaching_enquiry()
{
    $session = session();
    $userId = $session->get('user_id');
    $role = $session->get('role');

    $userModel = new \App\Models\UserModel();
    $coachModel = new \App\Models\CoachModel();
    $enquiryModel = new \App\Models\EnquiryModel();

    $enquiryModel = $enquiryModel
        ->select('
            enquiries.*, 
            coaches.name as coach_name, 
            sports.sport_name, 
            users.name as user_name, 
            users.email as user_email, 
            users.phone as user_contact
        ')
        ->join('coaches', 'coaches.id = enquiries.coach_id')
        ->join('sports', 'sports.id = coaches.sport_id')
        ->join('users', 'users.id = enquiries.user_id');

    if ($role === 'coach') {
    $userModel = new \App\Models\UserModel();
    $coachModel = new \App\Models\CoachModel();

    $user = $userModel->find($userId);

    $coach = $coachModel->where('name', $user['name'])->first();

    if (!$coach) {
        $enquiries = [];
        return view('admin/coaching_enquiry', ['enquiries' => $enquiries]);
    }

    $enquiryModel = $enquiryModel->where('enquiries.coach_id', $coach['id']);
}
    // admin sees all

    $enquiries = $enquiryModel->orderBy('enquiries.created_at', 'DESC')->findAll();

    return view('admin/coaching_enquiry', ['enquiries' => $enquiries]);
}







    public function delete_enquiry($id)
    {
        $model = new EnquiryModel();
        $model->delete($id);

        return redirect()->to('coaching_enquiry')->with('success', 'Enquiry deleted successfully!');
    }




public function batch_enquiry()
{
    $enquiryModel = new EnquiryModel();

    $enquiries = $enquiryModel
        ->select('
            enquiries.*,
            coaches.name as coach_name,
            users.name as student_name
        ')
        ->join('coaches', 'coaches.id = enquiries.coach_id')
        ->join('users', 'users.id = enquiries.user_id')
        ->orderBy('enquiries.created_at', 'DESC')
        ->findAll();

    return view('admin/batch_enquiry', ['enquiries' => $enquiries]);
}



}