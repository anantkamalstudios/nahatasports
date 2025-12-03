<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->get('/', 'User\Home::index');
$routes->get('login', 'Admin\Login::login');
$routes->post('login/check', 'Admin\Login::checkLogin');
$routes->get('logout', 'Admin\Login::logout');
$routes->post('save_registration', 'User\Register::save_registration');
$routes->post('user/googleLoginProcess', 'Admin\Login::googleLoginProcess');
$routes->get('forgot-password', 'Admin\Login::forgotPasswordPage');
$routes->get('verify-otp', 'Admin\Login::verifyOtpPage');
$routes->get('reset-password', 'Admin\Login::resetPasswordPage');



// ✅ Auth-protected routes
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::dashboard');

    // sports
    $routes->get('/sport', 'Admin\Sports::sport');
    $routes->get('/add_sport', 'Admin\Sports::add_sport');
    $routes->post('/save_sport', 'Admin\Sports::save_sport');
    $routes->get('/edit_sport/(:num)', 'Admin\Sports::edit_sport/$1');
    $routes->post('/update_sport/(:num)', 'Admin\Sports::update_sport/$1');
    $routes->get('/delete_sport/(:num)', 'Admin\Sports::delete_sport/$1');

    // coach
    $routes->get('/admin_coach', 'Admin\Coach::admin_coach');
    $routes->get('/add_coach', 'Admin\Coach::add_coach');
    $routes->post('/save_coach', 'Admin\Coach::save_coach');
    $routes->get('/edit_coach/(:num)', 'Admin\Coach::edit_coach/$1');
    $routes->post('/update_coach/(:num)', 'Admin\Coach::update_coach/$1');
    $routes->get('/delete_coach/(:num)', 'Admin\Coach::delete_coach/$1');

    // $routes->get('/coach_list/(:num)', 'Admin\Coach::coach_list/$1');

    // enqueries
    $routes->get('/coaching_enquiry', 'Admin\Enquiry::coaching_enquiry');
    // $routes->get('/dashboard', 'Admin\Enquiry::index');
    $routes->get('/batch_enquiry', 'Admin\Enquiry::batch_enquiry');
    $routes->get('/delete_enquiry/(:num)', 'Admin\Enquiry::delete_enquiry/$1');

    // students
    $routes->get('/students', 'Admin\Students::students');
    $routes->get('details/(:num)', 'Admin\Students::details/$1');
    $routes->get('feedback/(:num)', 'Admin\Students::feedback/$1');
    $routes->post('feedback/(:num)', 'Admin\Students::submitFeedback/$1');

    $routes->get('/feedback_view', 'Admin\Students::feedback_view');
    //  $routes->get('admin/feedback_view', 'Admin\Students::feedback_view');

    $routes->get('/sport_list', 'Admin\Students::sport_list');

    $routes->get('sport-coaches/(:num)', 'Admin\Students::sportCoaches/$1');
    $routes->get('enroll_course/(:num)', 'Admin\Students::enrollCourse/$1');
    $routes->get('my-enrollments', 'Admin\Students::myEnrollments');
    $routes->post('enrollments/toggle_status/(:num)', 'Admin\Students::toggle_status/$1');

    $routes->get('/booked_court_response', 'Admin\Students::booked_court_response');





    // court responce
    $routes->get('/court_response', 'Admin\CourtResponse::courtresponse');
    $routes->get('/court_response/set_status/(:num)/(:any)', 'Admin\CourtResponse::setStatus/$1/$2');

    // frontend
    $routes->match(['get', 'post'], 'booking_summary', 'BookingController::booking_summary');
    $routes->match(['get', 'post'], 'qrcode', 'BookingController::qrcode');
    $routes->post('save-booking-session', 'BookingController::saveBookingSession');
    $routes->match(['get', 'post'], 'book_res', 'BookingController::book_res');
    $routes->post('verify-payment', 'BookingController::verifyPayment');


    // save user solve issue



    // home page
    $routes->get('/cms', 'Cms::cms');

    // shankar
    $routes->get('/hero', 'Cms::hero');
    $routes->get('/add_hero', 'Cms::add_hero');
    $routes->post('/save_hero', 'Cms::save_hero');
    $routes->get('/edit_hero/(:num)', 'Cms::edit_hero/$1');
    $routes->post('/update_hero/(:num)', 'Cms::update_hero/$1');
    $routes->get('/delete_hero/(:num)', 'Cms::delete_hero/$1');

    $routes->get('/program', 'Cms::program');
    $routes->get('/add_program', 'Cms::add_program');
    $routes->post('/save_program', 'Cms::save_program');
    $routes->get('/edit_program/(:num)', 'Cms::edit_program/$1');
    $routes->post('/update_program/(:num)', 'Cms::update_program/$1');
    $routes->get('/delete_program/(:num)', 'Cms::delete_program/$1');

    $routes->get('/courtorground', 'Cms::courtorground');
    $routes->get('/add_courtorground', 'Cms::add_courtorground');
    $routes->post('/save_courtorground', 'Cms::save_courtorground');
    $routes->get('/edit_courtorground/(:num)', 'Cms::edit_courtorground/$1');
    $routes->post('/update_courtorground/(:num)', 'Cms::update_courtorground/$1');
    $routes->get('/delete_courtorground/(:num)', 'Cms::delete_courtorground/$1');

    $routes->get('/multicenter', 'Cms::multicenter');
    $routes->get('/add_multicenter', 'Cms::add_multicenter');
    $routes->post('/save_multicenter', 'Cms::save_multicenter');
    $routes->get('/edit_multicenter/(:num)', 'Cms::edit_multicenter/$1');
    $routes->post('/update_multicenter/(:num)', 'Cms::update_multicenter/$1');
    $routes->get('/delete_multicenter/(:num)', 'Cms::delete_multicenter/$1');

    $routes->get('/studentparents', 'Cms::studentparents');
    $routes->get('/add_studentparents', 'Cms::add_studentparents');
    $routes->post('/save_studentparents', 'Cms::save_studentparents');
    $routes->get('/edit_studentparent/(:num)', 'Cms::edit_studentparent/$1');
    $routes->post('/update_studentparents/(:num)', 'Cms::update_studentparents/$1');
    $routes->get('/delete_studentparent/(:num)', 'Cms::delete_studentparent/$1');


    $routes->get('/events', 'Cms::events');
    $routes->get('/add_event', 'Cms::add_event');
    $routes->post('/save_event', 'Cms::save_event');
    $routes->get('/edit_event/(:num)', 'Cms::edit_event/$1');
    $routes->post('/update_event/(:num)', 'Cms::update_event/$1');
    $routes->get('/delete_event/(:num)', 'Cms::delete_event/$1');



    $routes->get('/testimonials', 'Cms::testimonials');
    $routes->get('/add_testimonial', 'Cms::add_testimonial');
    $routes->post('/save_testimonial', 'Cms::save_testimonial');
    $routes->get('/edit_testimonial/(:num)', 'Cms::edit_testimonial/$1');
    $routes->post('/update_testimonial/(:num)', 'Cms::update_testimonial/$1');
    $routes->get('/delete_testimonial/(:num)', 'Cms::delete_testimonial/$1');

    $routes->get('/faq', 'Cms::faq');
    $routes->get('/add_faq', 'Cms::add_faq');
    $routes->post('/save_faq', 'Cms::save_faq');
    $routes->get('/edit_faq/(:num)', 'Cms::edit_faq/$1');
    $routes->post('/update_faq/(:num)', 'Cms::update_faq/$1');
    $routes->get('/delete_faq/(:num)', 'Cms::delete_faq/$1');

    // privacy policy
    $routes->get('/privacy_policy', 'Admin\Privacy::privacy_policy');
    $routes->get('/add_privacy_policy', 'Admin\Privacy::add_privacy_policy');
    $routes->post('/save_privacy_policy', 'Admin\Privacy::save_privacy_policy');
    $routes->get('/edit_privacy_policy/(:num)', 'Admin\Privacy::edit_privacy_policy/$1');
    $routes->post('/update_privacy_policy/(:num)', 'Admin\Privacy::update_privacy_policy/$1');
    $routes->get('/delete_privacy_policy/(:num)', 'Admin\Privacy::delete_privacy_policy/$1');

    // cancelatioon policy
    $routes->get('/cancelation_policy', 'Admin\Cancelation::cancelation_policy');
    $routes->get('/add_cancelation_policy', 'Admin\Cancelation::add_cancelation_policy');
    $routes->post('/save_cancelation_policy', 'Admin\Cancelation::save_cancelation_policy');
    $routes->get('/edit_cancelation_policy/(:num)', 'Admin\Cancelation::edit_cancelation_policy/$1');
    $routes->post('/update_cancelation_policy/(:num)', 'Admin\Cancelation::update_cancelation_policy/$1');
    $routes->get('/delete_cancelation_policy/(:num)', 'Admin\Cancelation::delete_cancelation_policy/$1');
    
    
    // Centers
    $routes->get('locations', 'LocationController::index');
    $routes->get('toggle-location/(:num)', 'LocationController::toggleLocationStatus/$1');
    $routes->get('api/locations', 'LocationController::getLocationsApi');
    $routes->post('add-location', 'LocationController::addLocation');
    $routes->post('edit-location', 'LocationController::editLocation');
    $routes->delete('delete-location/(:num)', 'LocationController::deleteLocation/$1');
    




    // disclaimer
    $routes->get('/disclaimer', 'Admin\Disclaimer::disclaimer');
    $routes->get('/add_disclaimer', 'Admin\Disclaimer::add_disclaimer');
    $routes->post('/save_disclaimer', 'Admin\Disclaimer::save_disclaimer');
    $routes->get('/edit_disclaimer/(:num)', 'Admin\Disclaimer::edit_disclaimer/$1');
    $routes->post('/update_disclaimer/(:num)', 'Admin\Disclaimer::update_disclaimer/$1');
    $routes->get('/delete_disclaimer/(:num)', 'Admin\Disclaimer::delete_disclaimer/$1');

    // terms
    $routes->get('/terms', 'Admin\Terms::terms');
    $routes->get('/add_terms', 'Admin\Terms::add_terms');
    $routes->post('/save_terms', 'Admin\Terms::save_terms');
    $routes->get('/edit_terms/(:num)', 'Admin\Terms::edit_terms/$1');
    $routes->post('/update_terms/(:num)', 'Admin\Terms::update_terms/$1');
    $routes->get('/delete_terms/(:num)', 'Admin\Terms::delete_terms/$1');

    // Holidays
    $routes->get('/holidays', 'Admin\Holidays::holidays');
    $routes->get('/add_holidays', 'Admin\Holidays::add_holidays');
    $routes->post('/save_holidays', 'Admin\Holidays::save_holidays');
    $routes->get('/edit_holidays/(:num)', 'Admin\Holidays::edit_holidays/$1');
    $routes->post('/update_holidays/(:num)', 'Admin\Holidays::update_holidays/$1');
    $routes->get('/delete_holidays/(:num)', 'Admin\Holidays::delete_holidays/$1');

    // equipment_rental
    $routes->get('/equipment', 'Admin\Equipment::equipment');
    $routes->get('/add_equipment', 'Admin\Equipment::add_equipment');
    $routes->post('/save_equipment', 'Admin\Equipment::save_equipment');
    $routes->get('/edit_equipment/(:num)', 'Admin\Equipment::edit_equipment/$1');
    $routes->post('/update_equipment/(:num)', 'Admin\Equipment::update_equipment/$1');
    $routes->get('/delete_equipment/(:num)', 'Admin\Equipment::delete_equipment/$1');

    // tournaments
    $routes->get('/tournament', 'Admin\Tournament::tournament');
    $routes->get('/add_tournament', 'Admin\Tournament::add_tournament');
    $routes->post('/save_tournament', 'Admin\Tournament::save_tournament');
    $routes->get('/edit_tournament/(:num)', 'Admin\Tournament::edit_tournament/$1');
    $routes->post('/update_tournament/(:num)', 'Admin\Tournament::update_tournament/$1');
    $routes->get('/delete_tournament/(:num)', 'Admin\Tournament::delete_tournament/$1');


    $routes->get('/tournament', 'Admin\Tournament::tournament');
    $routes->get('/add_tournament', 'Admin\Tournament::add_tournament');
    $routes->post('/save_tournament', 'Admin\Tournament::save_tournament');
    $routes->get('/edit_tournament/(:num)', 'Admin\Tournament::edit_tournament/$1');
    $routes->post('/update_tournament/(:num)', 'Admin\Tournament::update_tournament/$1');
    $routes->get('/delete_tournament/(:num)', 'Admin\Tournament::delete_tournament/$1');




    $routes->get('/aboutus', 'Admin\Aboutus::aboutus');
    $routes->get('/add_aboutus', 'Admin\Aboutus::add_aboutus');
    $routes->post('/save_aboutus', 'Admin\Aboutus::save_aboutus');
    $routes->get('/edit_aboutus/(:num)', 'Admin\Aboutus::edit_aboutus/$1');
    $routes->post('/update_aboutus/(:num)', 'Admin\Aboutus::update_aboutus/$1');
    $routes->get('/delete_aboutus/(:num)', 'Admin\Aboutus::delete_aboutus/$1');


    $routes->get('/contactus', 'Admin\Contactus::contactus');
    
    
    $routes->get('about-us', 'AboutUsController::index');              
    $routes->get('about-us/form', 'AboutUsController::form/$1'); 
    $routes->get('about-us/form/(:num)?', 'AboutUsController::form/$1'); 
    $routes->post('about-us/save', 'AboutUsController::save');        
    $routes->get('about-us/delete/(:num)', 'AboutUsController::delete/$1'); 
    
    // FeesModule
    $routes->get('fees_module', 'Admin\FeesModule::index');
    
    $routes->group('', ['namespace' => 'App\Controllers\Admin'], function($routes) {
        $routes->get('student_parents', 'StudentParentController::index');
        $routes->get('payments', 'StudentParentController::payments');
        $routes->get('book_court', 'StudentParentController::bookCourt');
        $routes->post('student/book_court/submit', 'StudentParentController::submit');
    });

    
    // Mark Fees Routes
    $routes->group('markfees', ['namespace' => 'App\Controllers\Admin'], function($r) {
        $r->get('/', 'MarkFeesController::index');
        $r->post('add', 'MarkFeesController::add');
        $r->get('paid/(:num)', 'MarkFeesController::markPaid/$1');
        $r->get('unpaid/(:num)', 'MarkFeesController::markUnpaid/$1');
    });


$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('feesmodule', 'FeesModule::index');             
    // $routes->get('api/fees', 'FeesModule::api');
    $routes->post('feesmodule/approve/(:num)', 'FeesModule::approveFee/$1');
    $routes->post('feesmodule/reject/(:num)', 'FeesModule::rejectFee/$1');
    $routes->get('feesmodule/expire', 'FeesModule::expirePasses'); // cron
});

$routes->group('coach', ['namespace' => 'App\Controllers\Coach'], function($routes) {
    $routes->get('attendance', 'Attendance::index');       
    $routes->post('attendance/save', 'Attendance::save'); 
    $routes->match(['get', 'post'],'scan_attendance', 'Attendance::scan_attendance');
    $routes->match(['get', 'post'],'attendance/scan', 'Attendance::scan');
});

$routes->group('student', ['namespace' => 'App\Controllers\Student'], function($routes) {
    $routes->get('attendance/calendar', 'Attendance::calendar'); 
});


$routes->get('create_qr', 'QrController::index');          
$routes->post('qr/generate', 'QrController::generate'); 
$routes->get('qr/view/(:num)', 'QrController::view/$1');
$routes->get('qr/edit/(:num)', 'QrController::edit/$1');
$routes->post('qr/update/(:num)', 'QrController::update/$1');








// $routes->post('booking/confirm/(:num)', 'Admin\Tournament::confirmBooking/$1', ['filter' => 'auth']);
// $routes->post('booking/confirm/(:num)', 'Admin\Tournament::confirmBooking/$1', ['filter' => 'auth']);
$routes->post('booking/confirm/(:num)', 'Admin\Tournament::confirmBooking/$1');
$routes->get('booking/pass/(:num)', 'Admin\Tournament::bookingPass/$1');
$routes->get('event_pass', 'Admin\Tournament::event_pass');

// POST route for booking submission
$routes->post('tournaments/book/(:num)', 'Admin\Tournament::initiateBooking/$1');

// Existing routes
$routes->post('tournaments/verify-payment', 'Admin\Tournament::verifyPayment');
$routes->get('tournaments/pass/(:num)', 'Admin\Tournament::bookingPass/$1');




$routes->get('admin/qr/(:num)', 'Admin\FeesModule::generate/$1');

$routes->get('security-gate', 'Admin\SecurityGateController::index');
$routes->post('security-gate/scan', 'Admin\SecurityGateController::scan');
// $routes->get('visitor_pass_list', 'Admin\SecurityGateController::visitor_pass_list');
$routes->get('visitor_pass_list', 'Admin\SecurityGateController::visitor_pass_list');
$routes->post('visitor_pass_list', 'Admin\SecurityGateController::visitor_pass_list');

// Export
$routes->get('visitor_pass_export_excel', 'Admin\SecurityGateController::export_excel');
$routes->get('visitor_pass_export_pdf', 'Admin\SecurityGateController::export_pdf');


   $routes->get('visitor_pass', 'VisitorPassController::index');
    $routes->get('visitor_pass/create', 'VisitorPassController::create');
    $routes->post('visitor_pass/store', 'VisitorPassController::store');
    $routes->get('visitor_pass/show/(:num)', 'VisitorPassController::show/$1');
    $routes->get('visitor_pass/downloadPdf/(:num)', 'VisitorPassController::downloadPdf/$1');
});

// $routes->group('visitor_pass', ['filter' => 'auth'], function($routes) {
 
// });

$routes->get('/', 'User\Home::index');

$routes->get('/coach', 'User\Coach::coach');
$routes->get('/coach_', 'User\Coach::coach_');
$routes->get('coach_list/(:num)', 'User\Coach::coach_list/$1');
$routes->get('/coach_list_/(:num)', 'User\Coach::coach_list_/$1');

$routes->get('/instant_enquiry/(:num)', 'User\Enquiry::instantEnquiry/$1');


$routes->get('/court', 'User\Home::court');
$routes->get('/contact', 'User\Home::contact');
$routes->post('/save_contact', 'User\Home::save_contact');
$routes->get('/court_sport', 'User\Home::court_sport');
$routes->get('/get-booked-slots', 'User\Home::court_sport');

$routes->get('/court_sport_list', 'User\Home::court_sport_list');
$routes->get('court_sport_list/(:segment)', 'User\Home::court_sport_list/$1');

$routes->get('/coach_list/(:num)', 'Admin\Coach::coach_list/$1');

$routes->get('profile', 'ProfileController::index');
$routes->post('profile/update', 'ProfileController::update');

$routes->get('/privacy', 'User\Home::privacy');
$routes->get('/cancelationpolicy', 'User\Home::cancelationpolicy');
$routes->get('/disclaimer_', 'User\Home::disclaimer_');
$routes->get('/termsandcondition', 'User\Home::termsandcondition');
$routes->get('/holidays_list', 'User\Home::holidays_list');
$routes->get('/equipment_rental', 'User\Home::equipment_rental');
$routes->get('/event', 'User\Home::tournaments');
$routes->get('/about_us', 'User\Home::about_us');
$routes->get('api/events_api', 'User\Home::events_api');



$routes->get('responce', 'Responce::index');
$routes->get('sports_list', 'Sports::index');
$routes->get('available-slots', 'SlotAvailability::index');

// paymentgetway
$routes->match(['get', 'post'], 'verify-payment', 'BookingController::verifyPayment');
// session api
// $routes->match(['get', 'post'], 'api-login', 'LoginApiController::login');
$routes->post('api/login', 'LoginApiController::login');
$routes->match(['get', 'post'], 'api/verifyPayment', 'LoginApiController::verifyPayment');
$routes->match(['get', 'post'], 'api/google_login', 'LoginApiController::google_login');

$routes->post('forgot-password', 'LoginApiController::forgotPassword');
$routes->post('verify-otp', 'LoginApiController::verifyOtp');
$routes->post('reset-password', 'LoginApiController::resetPassword');

$routes->post('api/register', 'LoginApiController::save_registration');
$routes->get('api/(:num)/edit', 'LoginApiController::edit_registration/$1');
$routes->post('api/(:num)/update', 'LoginApiController::update_registration/$1');
$routes->get('api/student_dashboard', 'Admin\StudentParentController::student_dashboard');
$routes->get('api/paymentsAPI', 'Admin\StudentParentController::paymentsAPI');
$routes->post('api/bookCourt', 'Admin\StudentParentController::bookCourtAPI');

$routes->get('api/fetchslots', 'Fetchslots::index');
// $routes->get('fetch-slots', 'Fetchslots::index');
$routes->get('booking', 'Fetchslots::index');
$routes->post('booking_new', 'Fetchslots::indexNew');


$routes->group('issue_pass', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'IssuePass::index');
    $routes->post('create', 'IssuePass::create');
    $routes->get('slots/(:num)', 'IssuePass::slots/$1');
});


$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('blocked-slots', 'BlockSlotController::index');
    $routes->post('api/block-slot', 'BlockSlotController::blockSlotApi');
    $routes->post('api/unblock-slot', 'BlockSlotController::unblockSlotApi');
    $routes->get('api/blocked-slots', 'BlockSlotController::listBlockedApi');
});



// Admin
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes){
    // Categories
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->get('categories/delete/(:num)', 'CategoryController::delete/$1');

    // Blogs
    $routes->get('blogs', 'BlogController::index');
    $routes->get('blogs/create', 'BlogController::create');
    $routes->post('blogs/store', 'BlogController::store');
    $routes->get('blogs/edit/(:num)', 'BlogController::edit/$1');
    $routes->post('blogs/update/(:num)', 'BlogController::update/$1'); 
    $routes->get('blogs/delete/(:num)', 'BlogController::delete/$1');
});

// Blog frontend
$routes->get('blogs', 'BlogController::index');
$routes->get('blogs/category/(:segment)', 'BlogController::category/$1');
$routes->get('blogs/(:segment)', 'BlogController::detail/$1');

    
    $routes->group('api', function($routes) {
        $routes->match(['get', 'post'], 'save-booking', 'Api\BookingApiController::saveBookingSession');
        $routes->match(['get', 'post'], 'booking-summary', 'Api\BookingApiController::getBookingSummary');
        $routes->match(['get', 'post'], 'finalize-booking', 'Api\BookingApiController::finalizeBooking');
        $routes->match(['get', 'post'], 'saveAndFinalizeBooking', 'Api\BookingApiController::saveAndFinalizeBooking');
        $routes->match(['get', 'post'], 'saveAndFinalizeBookinghudle', 'Api\BookingApiController::saveAndFinalizeBookinghudle');
        $routes->match(['get', 'post'], 'saveAndFinalizeBookingkhelomore', 'Api\BookingApiController::saveAndFinalizeBookingkhelomore');
        $routes->match(['get', 'post'],'booking/cancel/(:num)', 'Api\BookingApiController::cancel/$1');
        $routes->match(['get', 'post'],'booking/cancelApi/(:num)', 'Api\BookingApiController::cancelApi/$1');
        $routes->match(['get', 'post'], 'booking/cancelSlotByBookingId/(:num)', 'Api\BookingApiController::cancelSlotByBookingId/$1');
        $routes->match(['get', 'post'], 'courts_wise_price', 'Api\BookingApiController::courts_wise_price');
        $routes->match(['get', 'post'], 'booking_summary_app', 'Api\BookingApiController::booking_summary_app');
        
    });
    
    // API (no login required)
    $routes->group('api', ['namespace' => 'App\Controllers\Admin'], function($routes) {
        $routes->get('fees', 'MarkFeesController::indexAPI');
        $routes->post('fees/add', 'MarkFeesController::addAPI');
        $routes->post('fees/markPaid/(:num)', 'MarkFeesController::markPaidAPI/$1');
        $routes->post('fees/markUnpaid/(:num)', 'MarkFeesController::markUnpaidAPI/$1');
    });
    
    $routes->group('api', ['namespace' => 'App\Controllers\Admin'], function($routes) {
        $routes->post('scan', 'SecurityGateController::scanAPI');
    });

    $routes->get('admin/api/fees', 'Admin\FeesModule::api');
    $routes->post('fees/approve/(:num)', 'Admin\FeesModule::approveFeeAPI/$1'); 
    $routes->post('fees/reject/(:num)', 'Admin\FeesModule::rejectFeeAPI/$1');  
    $routes->post('api/booking/confirm', 'Admin\Tournament::confirm');
    $routes->get('api/tournaments', 'Admin\Tournament::api_tournaments');
    // $routes->post('api/tournaments/(:num)/book', 'Admin\Tournament::apiInitiateBooking/$1');
    $routes->post('api/tournaments/verify-payment', 'Admin\Tournament::apiVerifyPayment');
    $routes->post('api/get_booking_by_passcode', 'Admin\Tournament::get_booking_by_passcode');
    $routes->post('api/get_booking_by_passcode_new', 'Admin\Tournament::get_booking_by_passcode_new');
    $routes->post('api/update-passcode', 'LoginApiController::update_passcode');


    $routes->post('api/tournaments/(:num)/book', 'Admin\Tournament::apiInitiateBooking/$1');
    $routes->get('api/tournaments/(:num)/slots', 'Admin\Tournament::getSlots/$1');
    
    
    $routes->get('qr/page/(:num)', 'QrController::page/$1');
    $routes->get('/api/coach', 'User\Coach::apiCoach');
    // Instant enquiry API (with coach_id in URL)
    $routes->post('/api/instant-enquiry/(:num)', 'User\Enquiry::instantEnquiry/$1');

    // Instant enquiry API (JSON body only)
    $routes->post('/api/instant-enquiry', 'User\Enquiry::instantEnquiry');
    
    
    $routes->get('pass/(:num)', 'Admin\Tournament::viewPass/$1');
    
    $routes->get('notification', 'NotificationController::index');
    $routes->post('notification/send', 'NotificationController::send');
    $routes->get('notification/resend/(:num)', 'NotificationController::resend/$1');
    $routes->get('notification/activate/(:num)', 'NotificationController::activate/$1');
    $routes->get('notification/deactivate/(:num)', 'NotificationController::deactivate/$1');
    $routes->post('api/notification/send', 'NotificationController::apiSend');
    $routes->get('api/notifications/status', 'NotificationController::apiStatus');
    $routes->get('notification/edit/(:num)', 'NotificationController::edit/$1');  
    $routes->post('notification/update/(:num)', 'NotificationController::update/$1');
    $routes->get('notification/delete/(:num)', 'NotificationController::delete/$1');

    $routes->get('api/slots', 'SlotsAvailableController::index');


    $routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
        $routes->get('students', 'StudentController::index');
        $routes->get('feedback/(:num)', 'StudentController::getFeedback/$1');
        $routes->post('feedback/(:num)', 'StudentController::submitFeedback/$1');
        $routes->get('student/details/(:num)', 'StudentController::details/$1');
        $routes->post('enrollment/status/(:num)', 'StudentController::toggle_status/$1');
        
        $routes->get('sports', 'StudentController::sport_list');
        $routes->get('bookings', 'StudentController::booked_court_response');
        $routes->get('sport/coaches/(:num)', 'StudentController::sportCoaches/$1');
        
        $routes->post('enroll/(:num)', 'StudentController::enrollCourse/$1');
        $routes->get('my-enrollments', 'StudentController::myEnrollments');
    });

    $routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
        // Attendance APIs
        $routes->get('attendance/students', 'AttendanceController::students');
        $routes->post('attendance/save', 'AttendanceController::save');
        $routes->post('attendance/scan', 'AttendanceController::scan');
    });

    $routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
        $routes->get('profile/(:num)', 'ProfileController::index/$1');
        $routes->post('profile/update', 'ProfileController::update');
    });

$routes->group('student', ['namespace' => 'App\Controllers\Student'], function($routes) {
    $routes->get('attendance', 'Attendance::apicalendar');

});

$routes->post('api/dashboard', 'Api\DashboardController::index');
$routes->get('api/coaching-enquiry', 'Api\DashboardController::coaching_enquiry');
$routes->get('api/Visitor_passes', 'Admin\SecurityGateController::apiVisitor_passes');

$routes->group('api/visitor-pass', ['namespace' => 'App\Controllers\Api'], function($routes) {
    $routes->get('/', 'VisitorPassApiController::index');               
    $routes->post('create', 'VisitorPassApiController::create');        
    $routes->get('show/(:num)', 'VisitorPassApiController::show/$1');   
    $routes->get('pdf/(:num)', 'VisitorPassApiController::downloadPdf/$1'); 

});

