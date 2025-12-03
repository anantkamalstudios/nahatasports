<?php

namespace App\Controllers;

use App\Models\EnquiryModel;
use App\Models\CoachModel;
use App\Models\SportModel;

class Enquiry extends BaseController
{
    // public function instantEnquiry($coach_id)
    // {
    //     $session = session();
    //     $user_id = $session->get('user_id');  

    //     if (!$user_id) {
           
    //         return redirect()->to('/login')->with('error', 'Please login first.');
    //     }

    //     $model = new EnquiryModel();

    //     $model->insert([
    //         'user_id'  => $user_id,
    //         'coach_id' => $coach_id,
    //         'created_at' => date('Y-m-d H:i:s')
    //     ]);

    //     return redirect()->to('/')->with('success', 'Your enquiry has been sent!');
    // }

    public function instantEnquiry($coach_id)
{
    $session = session();
    $user_id = $session->get('user_id');

    if (!$user_id) {
        return redirect()->to('/login')->with('error', 'Please login first.');
    }

    $coachModel = new \App\Models\CoachModel();
    $coach = $coachModel->find($coach_id);

    if (!$coach) {
        return redirect()->back()->with('error', 'Coach not found.');
    }

    $sport_id = $coach['sport_id'];  

    $enquiryModel = new \App\Models\EnquiryModel();

    $enquiryModel->insert([
        'user_id'  => $user_id,
        'coach_id' => $coach_id,
        'created_at' => date('Y-m-d H:i:s')
    ]);

    return redirect()->to('/coach_list/' . $sport_id)->with('success', 'Your enquiry has been sent!');
}


// public function coaching_enquiry()
//     {
//          {
//             $enquiryModel = new EnquiryModel();
//             $coachModel = new CoachModel();
//             $sportModel = new SportModel();

//             // Get all enquiries with related coach & sport data
//             $enquiries = $enquiryModel
//                 ->select('enquiries.*, coaches.name as coach_name, sports.sport_name')
//                 ->join('coaches', 'coaches.id = enquiries.coach_id')
//                 ->join('sports', 'sports.id = coaches.sport_id')
//                 ->orderBy('enquiries.created_at', 'DESC')
//                 ->findAll();

//             return view('Coach/admin/coaching_enquiry', [
//                 'enquiries' => $enquiries
//             ]);
//         }
//     }



        public function coaching_enquiry()
        {
            $enquiryModel = new EnquiryModel();

            $enquiries = $enquiryModel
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
                ->join('users', 'users.id = enquiries.user_id')
                ->orderBy('enquiries.created_at', 'DESC')
                ->findAll();

            return view('Coach/admin/coaching_enquiry', [
                'enquiries' => $enquiries
            ]);
        }

        public function delete_enquiry($id)
            {
                $model = new \App\Models\EnquiryModel();
                $model->delete($id);

                return redirect()->to('coaching_enquiry')->with('success', 'Enquiry deleted successfully!');
            }

}