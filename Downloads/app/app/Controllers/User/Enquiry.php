<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;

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
    
    //     $coachModel = new \App\Models\CoachModel();
    //     $coach = $coachModel->find($coach_id);
    
    //     if (!$coach) {
    //         return redirect()->back()->with('error', 'Coach not found.');
    //     }
    
    //     $sport_id = $coach['sport_id'];  
    
    //     $enquiryModel = new \App\Models\EnquiryModel();
    
    //     $enquiryModel->insert([
    //         'user_id'  => $user_id,
    //         'coach_id' => $coach_id,
    //         'created_at' => date('Y-m-d H:i:s')
    //     ]);
    
    //     return redirect()->to('/coach')->with('success', 'Your enquiry has been sent!');
    // }
    
    
    
//   /**
//      * API: Instant Enquiry
//      * Works with either URL param (:num) or JSON body
//      */
//     public function instantEnquiry($coach_id = null)
//     {
//         $session  = session();
//         $user_id  = $session->get('user_id');

//         // Allow JSON fallback if session user is not available
//         if (!$user_id) {
//             $input   = $this->request->getJSON(true);
//             $user_id = $input['user_id'] ?? null;

//             if (!$user_id) {
//                 return $this->response->setJSON([
//                     'success' => false,
//                     'message' => 'Please login or provide user_id.'
//                 ]);
//             }

//             if (!$coach_id) {
//                 $coach_id = $input['coach_id'] ?? null;
//             }
//         }

//         // Validate required params
//         if (!$coach_id) {
//             return $this->response->setJSON([
//                 'success' => false,
//                 'message' => 'Coach ID is required.'
//             ]);
//         }

//         // Check coach exists
//         $coachModel = new CoachModel();
//         $coach      = $coachModel->find($coach_id);

//         if (!$coach) {
//             return $this->response->setJSON([
//                 'success' => false,
//                 'message' => 'Coach not found.'
//             ]);
//         }

//         // Save enquiry
//         $enquiryModel = new EnquiryModel();
//         $enquiryModel->insert([
//             'user_id'    => $user_id,
//             'coach_id'   => $coach_id,
//             'created_at' => date('Y-m-d H:i:s'),
//         ]);

//         return $this->response->setJSON([
//             'success' => true,
//             'message' => 'Your enquiry has been sent!',
//             'data'    => [
//                 'user_id'  => $user_id,
//                 'coach_id' => $coach_id,
//             ]
//         ]);
//     }


public function instantEnquiry($coach_id = null)
{
    $session  = session();
    $user_id  = $session->get('user_id');

    // Always read JSON input
    $input = $this->request->getJSON(true);

    // Fallback if not logged in
    $user_id  = $user_id ?? $input['user_id'] ?? null;
    $coach_id = $coach_id ?? $input['coach_id'] ?? null;

    if (!$user_id) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Please login or provide user_id.'
        ]);
    }

    if (!$coach_id) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Coach ID is required.'
        ]);
    }

    // Check if coach exists
    $coachModel = new CoachModel();
    $coach      = $coachModel->find($coach_id);

    if (!$coach) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Coach not found.'
        ]);
    }

    // Save enquiry
    $enquiryModel = new EnquiryModel();
    $enquiryModel->insert([
        'user_id'    => $user_id,
        'coach_id'   => $coach_id,
        'created_at' => date('Y-m-d H:i:s'),
    ]);

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Your enquiry has been sent!',
        'data'    => [
            'user_id'  => $user_id,
            'coach_id' => $coach_id,
        ]
    ]);
}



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