<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\HeroModel;
use App\Models\CoachingProgramModel;
use App\Models\CourtGroundModel;
use App\Models\CenterModel;
use App\Models\StudentParentFeatureModel;
use App\Models\TestimonialModel;
use App\Models\EventAnnouncementModel;
use App\Models\FaqModel;
use App\Models\SportModel;
use App\Models\PrivacyPolicyModel;
use App\Models\CancelationPolicyModel;
use App\Models\DisclaimerModel;
use App\Models\TermsModel;
use App\Models\Holidaysmodel;
use App\Models\EquipmentModel;
use App\Models\TournamentModel;
use App\Models\TournamentSlotModel;
use App\Models\EventBookingModel;
use App\Models\AboutusModel;
use App\Models\ContactModel;
use App\Models\AboutUsCenterModel;
use CodeIgniter\API\ResponseTrait; 

class Home extends BaseController
{
    
    use ResponseTrait; 

    public function index()
    {
        $heroModel = new HeroModel();
        $programModel = new CoachingProgramModel();
        $courtModel = new CourtGroundModel();
        $centerModel = new CenterModel();
        $featureModel = new StudentParentFeatureModel();
        $eventModel = new EventAnnouncementModel();
        $testimonialModel = new TestimonialModel();
        $faqModel = new FaqModel();
        $aboutmodel = new AboutUsCenterModel();

        $slides = $heroModel->findAll();
        $programs = $programModel->findAll();
        $courts = $courtModel->findAll();
        $multicenters = $centerModel->findAll();
        $studentparentfeatures = $featureModel->findAll();
        $events = $eventModel->findAll();
        $testimonials = $testimonialModel->findAll();
        $faqs = $faqModel->findAll();
        $aboutmodel = $aboutmodel->findAll();

        return view('user/index', [
            'slides' => $slides,
            'programs' => $programs,
            'courts' => $courts,
            'multicenters' => $multicenters,
            'studentparentfeatures' => $studentparentfeatures,
            'events' => $events,
            'testimonials' => $testimonials,
            'faqs' => $faqs,
            'centers' => $aboutmodel,
        ]);
    }

    public function court()
    {
        return view('user/court_view');
    }

    public function court_sport()
    {
        $model = new \App\Models\BookingModel();
    
        // Get all approved or pending bookings
        $bookings = $model
            ->whereIn('status', ['pending', 'approved'])
            ->findAll();
    
        $bookedSlots = [];
    
        foreach ($bookings as $booking) {
            $date = $booking['selected_date'];
            $court = $booking['court_name'];
            $slots = json_decode($booking['slots'], true) ?? [];
    
            foreach ($slots as $slot) {
                $bookedSlots[$date][$court][] = $slot;
            }
        }
    
        $request = service('request');
        $selectedDate = $request->getGet('date') ?? '';
        $selectedCourt = $request->getGet('court') ?? '';
    
        // ✅ NEW: Check if the logged-in user has a pending booking
        $session = session();
        $userId = $session->get('id');
        $hasPendingBooking = false;
    
        if ($userId) {
            $pendingBooking = $model
                ->where('user_id', $userId)
                ->where('status', 'pending')
                ->first();
    
            if ($pendingBooking) {
                $hasPendingBooking = true;
            }
        }

        return view('user/court_sport', [
            'bookedSlots' => $bookedSlots,
            'selectedDate' => $selectedDate,
            'selectedCourt' => $selectedCourt,
            'hasPendingBooking' => $hasPendingBooking
        ]);
    }
    
    public function court_sport_list($ground = null)
    {
        $model = new SportModel();
        $sports = $model->findAll();
    
        $allowedSports = ['Cricket', 'Basket Ball', 'Basketball', 'Badminton',  'Badminton', 'Pickle Ball'];
    
        // Filter by allowed sports AND ground
        $filtered = array_filter($sports, function ($sport) use ($allowedSports, $ground) {
            return in_array($sport['sport_name'], $allowedSports)
                   && ($ground ? $sport['ground'] == $ground : true);
        });
    
        $data['sports'] = array_values($filtered);
        $data['ground'] = $ground;
        // echo "<pre>";
        // print_r($data);die;
        return view('user/court_sport_list', $data);
    }

    // temp login
    public function user_login()
    {
        helper(['form']);

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'error' => $this->validator->listErrors(),
            ]);
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->login_model->getUserByEmail($email, 'user');

        if (!$user || !password_verify($password, $user->password)) {
            return $this->response->setJSON(['error' => 'Invalid email or password.']);
        }

        session()->regenerate();

        session()->set([
            'user_id'       => $user->user_id,
            'user_fullname' => $user->full_name,
            'user_email'    => $user->email,
            'user_logged_in' => true,
            'user_type'     => $user->type,
        ]);

        return $this->response->setJSON(['success' => 'Login successful.']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url());
    }

    public function user_register()
    {
        return view('user_register_view');
    }

    public function user_registration()
    {
        $rules = [
            'full_name'          => 'required|min_length[3]',
            'email'              => 'required|valid_email|is_unique[users.email]',
            'username'           => 'required|is_unique[users.username]',
            'password'           => 'required|min_length[6]',
            'newpassword'        => 'required|matches[password]',
            'phone'              => 'required|regex_match[/^[0-9]{10}$/]',
            'registration_agree' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'email'     => $this->request->getPost('email'),
            'username'  => $this->request->getPost('username'),
            'phone'     => $this->request->getPost('phone'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'type'      => 'user',
        ];

        $this->login_model->insert($data);

        return redirect()->to('/')->with('success', 'Registration successful. Please login.');
    }

    public function sports_comp()
    {
        $data['amenity_list']     = $this->venue_model->show_amenity_list();
        $data['sports_list']      = $this->venue_model->show_sports_list();
        return view('sport_complex_view', $data);
    }
    
    public function contact()
    {
        return view('user/contact');
    }
    
    public function save_contact()
    {
    $request = service('request');

    // Validate input (optional but recommended)
    $validation = \Config\Services::validation();

    $validation->setRules([
        'name'    => 'required|min_length[3]|max_length[255]',
        'email'   => 'required|valid_email',
        'subject' => 'required|max_length[255]',
        'message' => 'required|min_length[5]',
    ]);

    if (!$validation->withRequest($this->request)->run()) {
        // Validation failed - send back errors
        return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }

    // Load model
    $contactModel = new ContactModel();

    // Prepare data to save
    $data = [
        'name'       => $this->request->getPost('name'),
        'email'      => $this->request->getPost('email'),
        'subject'    => $this->request->getPost('subject'),
        'message'    => $this->request->getPost('message'),
        'created_at' => date('Y-m-d H:i:s'),
    ];

    // Save data to DB
    $contactModel->save($data);

    // Now send thank-you email to user
    // Load PHPMailer (assuming installed via Composer)
    require APPPATH . '../vendor/autoload.php';

    $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // SMTP settings - configure for your SMTP server
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';         
        $mail->SMTPAuth   = true;
        $mail->Username   = 'shankar.anantkamalstudios@gmail.com';     
        $mail->Password   = 'kxkf hquq fnbx hhhs';        
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('shankar.anantkamalstudios@gmail.com', 'Nahta Sports');
        $mail->addAddress($data['email'], $data['name']);   

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Thank You for Contacting Us!';
        $mail->Body    = "
            <p>Dear {$data['name']},</p>
            <p>Thank you for reaching out to us. We have received your message regarding: <strong>{$data['subject']}</strong>.</p>
            <p>Our team will get back to you shortly.</p>
            <br>
            <p>Best Regards,<br>Your Company Name</p>
        ";
        $mail->AltBody = "Dear {$data['name']},\n\nThank you for reaching out to us. We have received your message regarding: {$data['subject']}.\nOur team will get back to you shortly.\n\nBest Regards,\nYour Company Name";

        $mail->send();

    } catch (\PHPMailer\PHPMailer\Exception $e) {
        // You might want to log this error, but don't break the user flow
        log_message('error', "Mailer Error: {$mail->ErrorInfo}");
    }

    // Redirect back with success message
    return redirect()->back()->with('success', 'Thank you! Your message has been sent.');
}

    public function privacy()
    {
        $model = new \App\Models\PrivacyPolicyModel();
        $data['privacy'] = $model->findAll();
        return view('user/privacy', $data);
        
    }

    public function cancelationpolicy()
    {
        $model = new \App\Models\CancelationPolicyModel();
        $data['cancelationpolicy'] = $model->findAll();
        return view('user/cancelationpolicy', $data);
    }
    
    public function disclaimer_()
    {
        $model = new \App\Models\DisclaimerModel();
        $data['disclaimer_'] = $model->findAll();
        return view('user/disclaimer_', $data);
    }
    
    public function termsandcondition()
    {
        $model = new \App\Models\TermsModel();
        $data['termsandcondition'] = $model->findAll();
        return view('user/termsandcondition', $data);
    }

    public function holidays_list()
    {
        $model = new \App\Models\Holidaysmodel();    
        $data['holidays'] = $model->findAll();
        return view('user/holidays_list', $data);
    }
    
    public function equipment_rental()
    {
        $model = new \App\Models\EquipmentModel();
        $data['equipment'] = $model->findAll();
    
        return view('user/equipment_rental', $data);
    }
    
    public function tournaments()
    {
        helper('text');
    
        $tournamentModel = new TournamentModel();
        $slotModel       = new TournamentSlotModel();
        $bookingModel    = new EventBookingModel();
    
        // Get all tournaments
        $tournaments = $tournamentModel->findAll();
    
        foreach ($tournaments as &$tournament) {
            // Fetch slots with full details
            $slots = $slotModel
                ->select('id, slot_name, pass_date, pass_price, start_time, end_time,pass_type')
                ->where('tournament_id', $tournament['id'])
                ->findAll();
    
            // Add booked members per slot
            foreach ($slots as &$slot) {
                $slot['booked_members'] = $bookingModel
                    ->where('slot_id', $slot['id'])
                    ->countAllResults();
            }
    
            $tournament['slots'] = $slots;
        }
    
        $data['tournaments'] = $tournaments;
        return view('user/tournaments', $data);
    }

    public function about_us()
    {
        $model = new AboutusModel();
        $data['about_us'] = $model->findAll();
        return view('user/about_us', $data);
    }
    
    public function events_api()
    {
        helper('text');
        $tournamentModel = new TournamentModel();
        $slotModel       = new TournamentSlotModel();
        $bookingModel    = new EventBookingModel();
    
        // Get filter from query ?status=active|expired|upcoming
        $statusFilter = $this->request->getGet('status');
        $today        = date('Y-m-d');
    
        // Fetch all tournaments
        $tournaments = $tournamentModel
            ->select('id, image, title, content, created_at, updated_at')
            ->findAll();
    
        $result = [];
    
        foreach ($tournaments as $tournament) {
            // Fetch slots
            $slots = $slotModel
                ->select('id, slot_name, pass_date, pass_price, start_time, end_time, pass_type')
                ->where('tournament_id', $tournament['id'])
                ->findAll();
    
            // Add booked members count
            foreach ($slots as &$slot) {
                $slot['booked_members'] = $bookingModel
                    ->where('slot_id', $slot['id'])
                    ->countAllResults();
            }
    
            // Determine tournament status
            if (!empty($slots)) {
                $dates = array_column($slots, 'pass_date');
                sort($dates);
                $earliest = reset($dates);
                $latest   = end($dates);
    
                if ($latest < $today) {
                    $tournament['status'] = 'expired';
                } elseif ($earliest > $today) {
                    $tournament['status'] = 'upcoming';
                } else {
                    $tournament['status'] = 'active';
                }
            } else {
                $tournament['status'] = 'no slots';
            }
    
            // Include all if no filter is given, else filter by status
            if ($statusFilter) {
                if ($tournament['status'] === $statusFilter) {
                    $tournament['slots'] = $slots;
                    $result[] = $tournament;
                }
            } else {
                $tournament['slots'] = $slots;
                $result[] = $tournament;
            }
        }
    
        return $this->respond([
            'status' => 'success',
            'filter' => $statusFilter ?? 'all',
            'count'  => count($result),
            'data'   => $result,
        ]);
    }

}