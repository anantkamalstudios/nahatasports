<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="format-detection" content="telephone=no" />
    <link rel="icon" href="<?= base_url() ?>assets/images/nahatafav.jpg" type="image/x-icon" />
    <title>Nahata Sports Complex Pune | Cricket, Basketball, Badminton & Fitness.</title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="Join Nahata Sports Complex in Pune for cricket, basketball, badminton, skating & more. World-class coaching, court bookings & fitness programs for all ages." />
    <meta name="keywords" content="Nahata Sports Complex, sports facilities, cricket ground, football, basketball, indoor games, fitness center, sports club" />
    <meta name="author" content="Nahata Sport" />

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Nahata Sports Complex" />
    <meta property="og:description" content="Discover premium sports facilities at Nahata Sports Complex — from cricket grounds to indoor arenas, we have it all!" />
    <meta property="og:image" content="<?= base_url() ?>assets/images/nahatafav.jpg" />
    <meta property="og:url" content="<?= current_url() ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Nahata Sport" />

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Nahata Sports Complex" />
    <meta name="twitter:description" content="Premium sports facilities including cricket, football, basketball, and more at Nahata Sports Complex." />
    <meta name="twitter:image" content="<?= base_url() ?>assets/images/nahatafav.jpg" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SportsActivityLocation",
      "name": "Nahata Sports",
      "url": "https://nahatasports.com",
      "logo": "https://nahatasports.com/wp-content/uploads/2024/07/logo.png",
      "description": "Nahata Sports offers coaching and facilities for Badminton, Tennis, Cricket, Basketball, Skating, Karate, Dance, Zumba, Pickle Ball, and Kids Fitness in Pune.",
      "telephone": "+91 7098777797",
      "email": "nahatasports@gmail.com",
      "address": [
        {
          "@type": "PostalAddress",
          "streetAddress": "Nahata Sports Complex, Near Veer Baji Pasalkar Chowk, Near Wadgaon Highway Bridge, Wadgaon Bk",
          "addressLocality": "Pune",
          "addressRegion": "Maharashtra",
          "postalCode": "411030",
          "addressCountry": "IN"
        },
        {
          "@type": "PostalAddress",
          "streetAddress": "Aai Mata Mandir, Najushree Hall, on the way to Chowk, Ganga Dham",
          "addressLocality": "Pune",
          "addressRegion": "Maharashtra",
          "postalCode": "411037",
          "addressCountry": "IN"
        }
      ],
      "openingHours": [
        "Mo-Su 06:00-22:00"
      ],
      "sameAs": [
        "https://www.facebook.com/nahatasports",
        "https://www.instagram.com/nahatasports"
      ]
    }
    </script>
    
    <style>
    body {
        font-family: 'Poppins' !important;
    }

    .btn-reserve-court {
        margin-top: 10px;
        background: #322d77;
        border: none;
        border-radius: 50px;
        padding: 10px 20px;
        color: #fff;
        transition: background 0.3s ease, transform 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-reserve-court:hover {
        background: #221c5c;
        transform: translateY(-2px);
    }
   .btndesign {
        display: inline-block;
        vertical-align: middle;
        background: #322d77;
        border-radius: 50px;
        padding: 10px 28px;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(50, 45, 119, 0.3);
        transition: all 0.3s ease;
        margin-left: -0.5rem !important;
            --bs-nav-link-hover-color: rgb(255 255 255);
    }
    a.btndesign.nav-link {
        padding: 10px 20px !important;
    }


    .hero-content {
        max-width: 600px;
    }

    .carousel-indicators {
        bottom: 40px;
        /* move up a bit */
    }

    .carousel-indicators [data-bs-target] {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: white;
        opacity: 0.5;
    }

    .carousel-indicators .active {
        opacity: 1;
    }

    /* Card Grid Horizontal Scroll (optional, if needed) */
    .card-grid {
        display: flex;
        gap: 1rem;
        overflow-x: auto;
        padding-bottom: 1rem;
    }

    /* Custom Card */
    .card {
        min-width: 220px;
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s;
        text-align: center;
        flex: 0 0 auto;
    }

    .custom-card:hover {

        transform: translateY(-10px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
    }

    .card img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        margin-top: 1rem;
        border-radius: 50%;
    }

    .card-body {
        padding: 1rem;
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: 700;
    }


    /* Tabs */
    .nav-tabs .nav-link {
        border-radius: 50px;
        border: 2px solid #322d77;
        color: #322d77;
        font-weight: 600;
        text-transform: uppercase;
    }

    .nav-tabs .nav-link.active {
        background: #322d77;
        color: #fff;
    }

    /* faq */

    .accordion-item {
        transition: background-color 0.3s ease;
    }

    .accordion-collapse.collapse.show {
        background-color: #342C77;
        color: white;
    }

    .accordion-collapse.collapse.show .accordion-body,
    .accordion-collapse.collapse.show .accordion-header .accordion-button {
        color: white;
    }

    .accordion-button:not(.collapsed) {
        background-color: transparent;
        color: black;
        box-shadow: none;
    }

    /* call to action */

    .cta-section {
        background: linear-gradient(135deg, rgb(24, 58, 150), rgb(21, 116, 160));
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15), transparent);
        z-index: 1;
    }

    .cta-content {
        position: relative;
        z-index: 2;
    }

    .cta-title {
        font-size: 2.75rem;
        font-weight: 700;
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.3);
        margin-bottom: 40px;
        color: #ffffff;
    }

    .cta-btn {
        padding: 12px 35px;
        font-size: 1.15rem;
        font-weight: 600;
        border-radius: 50px;
        border: none;
        background-color: #ffffff;
        color: #1e3a8a;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .cta-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        background-color: #f0f9ff;
        color: #2dd4bf;
    }

    @media (max-width: 576px) {
        .cta-title {
            font-size: 2rem;
        }

        .cta-btn {
            padding: 10px 25px;
            font-size: 1rem;
            width: 100%;
            margin-bottom: 10px;
        }

        .d-flex {
            flex-direction: column;
            gap: 10px !important;
        }
    }

    /* button  */
    .btndesign {
        display: inline-block;
        vertical-align: middle;
        background: #322d77;
        border-radius: 50px;
        padding: 10px 28px;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(50, 45, 119, 0.3);
        transition: all 0.3s ease;
        margin-left: 1rem;
    }

    .btndesign:hover {
        background: #221c5c;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(50, 45, 119, 0.4);
    }


    /* map */
    .multi-center-section {
        max-width: 1100px;
        margin: auto;
    }

    .section-title {
        font-weight: 600;
        font-size: 2.8rem;
        text-align: center;
        margin-bottom: 3rem;
        color: #232946;
    }

    .center-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgb(0 0 0 / 0.1);
        padding: 30px;
        margin-bottom: 4rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
    }

    .center-card:hover {
        box-shadow: 0 12px 30px rgb(0 0 0 / 0.15);
        transform: translateY(-6px);
    }

    .left-accent {
        border-left: 6px solid #342C77;
        /* Indigo accent */
    }

    .right-accent {
        border-right: 6px solid #342C77;
        /* Green accent */
    }

    .center-title {
        font-weight: 600;
        color: #232946;
        font-size: 2rem;
        margin-bottom: 1.5rem;
    }

    .center-content {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .center-content.reverse {
        flex-direction: row-reverse;
    }

    .address-section,
    .sports-section {
        flex: 1 1 400px;
    }

    .address-section h5,
    .sports-section h5 {
        font-weight: 600;
        margin-bottom: 1rem;
        color: #394867;
    }

    .address-section p {
        line-height: 1.7;
        color: #6b7280;
        font-size: 1.1rem;
    }

    .map-wrapper {
        margin-top: 1rem;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgb(0 0 0 / 0.08);
    }

    .map-wrapper iframe {
        width: 100%;
        height: 250px;
        border: 0;
    }

    .sports-list {
        list-style: none;
        padding: 0;
        margin: 0 0 2rem 0;
        display: grid;
        grid-template-columns: repeat(2, minmax(140px, 1fr));
        gap: 0.8rem 2rem;
        color: #394867;
        font-weight: 500;
        font-size: 1.15rem;
    }

    .sports-list li {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    carousel-inner .icon {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        color: white;
        font-size: 1rem;
        width: 28px;
        height: 28px;
    }

    .bg-primary {
        background-color: #342C77;
    }

    .bg-success {
        background-color: #16a34a;
    }

    .carousel-wrapper {
        max-width: 400px;
        margin: auto;
    }

    .carousel-inner img {
        width: 100%;
        border-radius: 10px;
        object-fit: cover;
        /* height: 230px; */
    }

    .image-card {
        border: 1.5px solid #ccc;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        padding: 6px;
        background-color: #fff;
        transition: box-shadow 0.3s ease;
    }

    .image-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    /* login registration */

    .modal-header {
        background-color: #342C77;
        color: white;
    }

    .modal-footer .btn-primary {
        background-color: #342C77;
        border-color: #342C77;
    }

    .modal-footer .btn-primary:hover {
        background-color: #2a2360;
        border-color: #2a2360;
    }

    .modal-content {
        border-radius: 10px;
    }


    /* button for soprts */

    .btnsports {
        display: inline-block;
        vertical-align: middle;
        background: #322d77;
        border-radius: 50px;
        padding: 10px 28px;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(50, 45, 119, 0.3);
        transition: all 0.3s ease;
        /* margin-left: 1rem; */
    }

    .btnsports:hover {
        background: #221c5c;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(50, 45, 119, 0.4);
    }


    .selected-date {
        background-color: rgb(75, 73, 138) !important;
        border: 2px solid #302D77 !important;
    }

    .slot-list {
        display: none;
        margin-top: 20px;
        flex-direction: column;
    }

    .slot {
        cursor: pointer;
        padding: 10px;
        border: 1px solid #ddd;
        margin-bottom: 5px;
        border-radius: 5px;
        display: flex;
        justify-content: space-between;
    }

    .slot.selected {
        background-color: #302D77;
        border-color: #302D77;
        font-weight: bold;
        color: white;
    }

    .plus-icon {
        font-weight: bold;
        font-size: 18px;
        margin-left: 10px;
        cursor: pointer;
    }

    .bottom-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #ddd;
        padding-top: 15px;
        margin-top: 20px;
        font-size: 18px;
    }

    .bottom-bar .total {
        font-weight: bold;
    }
    </style>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-T4BT52PS');</script>
    <!-- End Google Tag Manager -->
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-T4BT52PS"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <meta name="msvalidate.01" content="A4E615B9DAEB2DFE091B05198D7635C9" />
    <meta name="google-site-verification" content="i6dCS52RA58z0nEwV0GXf3zpbGf9S8TNEC1LODCCxFs" />
</head>

<body>
    <!-- Header -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <div class="container">
                <!-- Logo -->
                <a class="navbar-brand" href="<?= base_url() ?>">
                    <img src="<?= base_url() ?>assets/theme/images/nahata_logo.png" alt="Nahata Sports Complex Pune logo" style="width: 200px;">
                </a>
    
                <!-- Toggler -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
    
                <!-- Navbar Links -->
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav ms-auto align-items-lg-center mb-2 mb-lg-0 gap-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url() ?>">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('coach') ?>">Coaching</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('about_us') ?>">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('contact') ?>">Contacts</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('blogs') ?>">Blogs</a>
                        </li>
    
                        <?php if (session()->get('logged_in')): ?>
                            <?php $role = session()->get('role'); ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= base_url('logout') ?>">Logout</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= base_url('/dashboard') ?>">Dashboard</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#registerModal">Register</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
                            </li>
                        <?php endif; ?>
    
                        <li class="nav-item">
                            <!-- Add nav-link class to this button so it also closes the menu -->
                            <a href="<?= base_url('court') ?>" class="btndesign nav-link">
                                Reserve a Court
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
    
                <!-- Modal Header -->
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="registerModalLabel"><i class="fas fa-user-plus me-2"></i> Student Registration</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
    
                <!-- Modal Body -->
                <div class="modal-body">
                    <form id="registerForm" method="post" action="<?= base_url('save_registration') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>
    
                        <!-- Personal Info -->
                        <fieldset class="border p-3 mb-3 rounded">
                            <legend class="float-none w-auto px-2">Personal Information</legend>
    
                            <div class="mb-3">
                                <label for="studentPhoto" class="form-label">Student Photo</label>
                                <input type="file" class="form-control" id="studentPhoto" name="student_photo" accept="image/*">
                            </div>
    
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="regName" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="dob" class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="dob" name="dob" required>
                                </div>
                            </div>
    
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="bloodGroup" class="form-label">Blood Group</label>
                                    <select class="form-select" id="bloodGroup" name="blood_group">
                                        <option value="">Select Blood Group</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <select class="form-select" name="gender">
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </fieldset>
    
                        <!-- Contact Info -->
                        <fieldset class="border p-3 mb-3 rounded">
                            <legend class="float-none w-auto px-2">Contact Information</legend>
    
                            <div class="mb-3">
                                <label for="regPhone" class="form-label">Mobile Number</label>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter mobile number" required pattern="[0-9]{10,15}" title="Enter a valid phone number">
                            </div>
    
                            <div class="mb-3">
                                <label for="parentContact" class="form-label">Parent / Guardian Contact Number(s)</label>
                                <input type="text" class="form-control" id="parentContact" name="parent_contact" placeholder="Enter parent contact numbers" pattern="[0-9, ]{10,30}" title="Enter valid phone numbers">
                            </div>
    
                            <div class="mb-3">
                                <label for="regEmail" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" required>
                            </div>
                        </fieldset>
    
                        
                        <!-- Login Info -->
                        <fieldset class="border p-3 mb-3 rounded">
                            <legend class="float-none w-auto px-2">Login Credentials</legend>
    
                            <div class="mb-3">
                                <label for="regPassword" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required minlength="6">
                            </div>
    
                            <div class="mb-3">
                                <label for="regConfirmPassword" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm password" required minlength="6">
                            </div>
                        </fieldset>
                        <!-- Login Info -->
                        <fieldset class="border p-3 mb-3 rounded">
                            <legend class="float-none w-auto px-2">Have a Pass Code (optional)</legend>
                        
                            <div class="mb-3">
                                <label for="passcode" class="form-label">Pass Code</label>
                                <input type="text" class="form-control" id="passcode" name="passcode" placeholder="Enter Pass Code">
                            </div>
                        </fieldset>
    
    
                        <!-- Form Buttons -->
                        <div class="modal-footer px-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i> Register</button>
                        </div>
                        <div id="google-register-btn" class="mt-3"></div>
                    </form>
                </div>
    
            </div>
        </div>
    </div>
   
    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="loginModalLabel">Login Form</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <?= csrf_field() ?>

                    <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('login/check') ?>">
                        <input type="hidden" name="redirect_url" value="<?= current_url() ?>">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="loginEmail" name="email"
                                placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="loginPassword" name="password"
                                placeholder="Enter your password" required>
                        </div>

                        <div class="modal-footer px-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                        <div id="google-login-btn" class="mt-3"></div>
                    </form>

                    <div class="text-end mt-2">
                        <a href="<?= base_url('forgot-password') ?>">Forgot Password?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= $this->renderSection('content') ?>
    
    <footer style="background: linear-gradient(135deg, #342C77 0%, #4B3FA3 100%); color: white; padding: 4rem 0;">
        <div class="container">
            <div class="row g-4">
    
                <!-- 1️⃣ Addresses with Maps -->
                <div class="col-md-6 d-flex flex-column flex-md-row justify-content-between mb-4">
                    <!-- Sinhagad Road Branch -->
                    <div class="mb-4 mb-md-0">
                        <h5 class="fw-bold mb-2">Sinhagad Road</h5>
                        <address class="mb-2">
                            Nahata Sports Complex , Near Veer<br>
                            Baji Pasalkar Chowk, Near Wadgaon <br>
                            Highway Bridge, Wadgaon Bk , Pune-411030
                            <!--Phone: +1 234 567 890<br>-->
                            <!--Email: <a href="mailto:info@nahatasports.com" class="text-white text-decoration-none">info@nahatasports.com</a>-->
                        </address>
                    </div>
    
                    <!-- Gangadham Chowk Branch -->
                    <div>
                        <h5 class="fw-bold mb-2">Gangadham Chowk</h5>
                        <address class="mb-2">
                            Aai Mata Mandir, Najushree Hall - <br>on the way of, to, Chowk,<br> Ganga Dham, Pune, Maharashtra 411037<br>
                            <!--Phone: +1 987 654 321<br>-->
                            <!--Email: <a href="mailto:info@nahatasports.com" class="text-white text-decoration-none">info@nahatasports.com</a>-->
                        </address>
                    </div>
                </div>
    
                <!-- 2️⃣ Quick Links -->
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Membership</a></li>
                        <li><a href="<?= base_url('about_us') ?>" class="text-white text-decoration-none">About Us</a></li>
                        <li><a href="<?= base_url('coach') ?>" class="text-white text-decoration-none">Coaching</a></li>
                        <li><a href="<?= base_url('contact') ?>" class="text-white text-decoration-none">Contact</a></li>
                        <li><a href="<?= base_url('holidays_list') ?>" class="text-white text-decoration-none">Holidays</a></li>
                        <li><a href="<?= base_url('equipment_rental') ?>" class="text-white text-decoration-none">Equipment Rental</a></li>
                        <li><a href="<?= base_url('event') ?>" class="text-white text-decoration-none">Events</a></li>
                    </ul>
                </div>
    
                <!-- 3️⃣ Policy -->
                <div class="col-md-3 mb-4">
                    <h5 class="fw-bold mb-3">Policy</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= base_url('privacy') ?>" class="text-white text-decoration-none">Privacy & Policy</a></li>
                        <li><a href="<?= base_url('cancelationpolicy') ?>" class="text-white text-decoration-none">Cancelation Policy</a></li>
                        <li><a href="<?= base_url('disclaimer_') ?>" class="text-white text-decoration-none">Disclaimer</a></li>
                        <li><a href="<?= base_url('termsandcondition') ?>" class="text-white text-decoration-none">Terms & Conditions</a></li>
                    </ul>
                </div>
    
            </div>
    
            <!-- 4️⃣ Social Media -->
            <div class="text-center mt-4">
                <h5 class="fw-bold mb-3">Follow Us</h5>
                <a href="https://www.facebook.com/nahatasportscomplex/" class="text-white me-3 fs-4" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://x.com/NahataSports" class="text-white me-3 fs-4" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
                <a href="https://www.instagram.com/nahatasportscomplex/" class="text-white me-3 fs-4" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="https://www.youtube.com/@nahatasportscomplexinfrana3197" class="text-white fs-4" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            </div>
    
            <!-- 5️⃣ Copyright -->
            <div class="text-center mt-3 small">
                &copy; 2025 Nahata Sports Complex. All rights reserved.
            </div>
        </div>
    </footer>
    
    <style>
    footer a:hover {
        color: #FFD700;
        text-decoration: underline;
    }
    
    footer h5 {
        border-bottom: 2px solid rgba(255,255,255,0.3);
        display: inline-block;
        padding-bottom: 4px;
    }
    
    @media (max-width: 767px) {
        .col-md-6.d-flex {
            flex-direction: column;
            gap: 2rem;
        }
        .col-md-6.d-flex > div {
            width: 100%;
        }
    }
    </style>

    <a href="https://wa.me/+917098777797 " class="whatsapp-float" target="_blank">
        <img src="<?= base_url() ?>assets/whatsapp.png" alt="WhatsApp" width="50" height="50">
    </a>

    <style>
    .whatsapp-float {
        position: fixed;
        width: 50px;
        height: 50px;
        bottom: 20px;
        right: 20px;
        z-index: 100;
    }

    .whatsapp-float img {
        width: 100%;
        height: 100%;
        /* border-radius: 50%; */
        /* box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3); */
        transition: transform 0.3s;
    }

    .whatsapp-float img:hover {
        transform: scale(1.1);
    }
    </style>

    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script>
      function handleCredentialResponse(response) {
          const idToken = response.credential;
    
          fetch("<?= base_url('user/googleLoginProcess') ?>", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({ idToken: idToken })
          })
          .then(res => res.json())
          .then(data => {
              if (data.status) {
                  window.location.href = "<?= base_url('/') ?>"; 
              } else {
                  alert("Google Login Failed: " + data.message);
              }
          });
      }
    
    //   window.onload = function () {
    //       google.accounts.id.initialize({
    //           client_id: "69937713669-t3v8j3mlgt197meogeubie66aekekpi3.apps.googleusercontent.com",
    //           callback: handleCredentialResponse
    //       });
    
    //       google.accounts.id.renderButton(
    //           document.getElementById("google-login-btn"),
    //           { theme: "outline", size: "large" }
    //       );
    //   };
    window.onload = function () {
        google.accounts.id.initialize({
            client_id: "69937713669-t3v8j3mlgt197meogeubie66aekekpi3.apps.googleusercontent.com",
            callback: handleCredentialResponse
        });
    
        google.accounts.id.renderButton(
            document.getElementById("google-login-btn"),
            { theme: "outline", size: "large" }
        );
    
        google.accounts.id.renderButton(
            document.getElementById("google-register-btn"),
            { theme: "outline", size: "large" }
        );
    };

    </script>

    <?php if (session()->getFlashdata('swal_success')): ?>
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '<?= session()->getFlashdata('swal_success') ?>'
    });
    </script>
    <?php endif; ?>

    <?php if (session()->getFlashdata('swal_error')): ?>
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '<?= session()->getFlashdata('swal_error') ?>'
    });
    </script>
    <?php endif; ?>

    <!--  -->
    <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();

        var form = this;
        var formData = new FormData(form);

        fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.message,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = 'https://nahatasports.com/';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong. Please try again.'
                });
            });
    });
    </script>

    <?php if(session()->getFlashdata('swal_success')): ?>
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '<?= session()->getFlashdata("swal_success") ?>'
    });
    </script>
    <?php endif; ?>

    <!-- Bootstrap Icons CDN for social media icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />


    <!-- shankar -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ Collapse navbar on nav-link click (for mobile only) -->
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const navbarCollapse = document.getElementById("mainNavbar");
        const navLinks = navbarCollapse.querySelectorAll(".nav-link");
    
        navLinks.forEach((link) => {
          link.addEventListener("click", function () {
            // Collapse only on mobile screens
            if (window.innerWidth < 992) {
              const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
              if (bsCollapse) {
                bsCollapse.hide();
              }
            }
          });
        });
      });
    </script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
    
        <?php if(session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '<?= session()->getFlashdata('success') ?>',
                confirmButtonText: 'OK'
            });
        <?php endif; ?>
    
        <?php if(session()->getFlashdata('errors')): ?>
            let errors = <?php echo json_encode(session()->getFlashdata('errors')); ?>;
            let errorMessages = '';
            for (let key in errors) {
                if (errors.hasOwnProperty(key)) {
                    errorMessages += errors[key] + '\n';
                }
            }
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                html: errorMessages.replace(/\n/g, '<br>'),
                confirmButtonText: 'OK'
            });
        <?php endif; ?>
    
    });
    </script>

</body>

</html>