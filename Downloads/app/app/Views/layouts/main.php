<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Dashboard' ?></title>

    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.css" rel="stylesheet">
    <link rel="icon" href="https://nahatasports.com/assets/images/nahatafav.jpg" type="image/x-icon" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #343a40;
            padding-top: 20px;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar a {
            color: #fff;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-weight: 500;
        }

        .sidebar a:hover {
            background-color: #495057;
            color: #FFD700;
        }

        .sidebar-heading {
            color: #adb5bd;
            padding: 10px 20px;
            font-size: 12px;
            text-transform: uppercase;
        }

        /* Main content */
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        /* Card styles */
        .dashboard-card {
            border-radius: 10px;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <span class="navbar-text text-white">
                            Welcome, <strong><?= htmlspecialchars(session('name')) ?></strong>
                        </span>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('profile') ?>">Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('logout') ?>">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
    <!-- Logo -->
    <a class="navbar-brand d-block text-center py-3" href="<?= base_url('dashboard') ?>">
        <img src="<?= base_url('assets/theme/images/nahatalogo.png') ?>" alt="Nahata Sport Logo" style="width: 180px;">
    </a>

    <div class="sidebar-heading">Main</div>
    <a href="<?= base_url('dashboard') ?>" class="me-3 text-decoration-none">
        <i class="fas fa-home"></i> Dashboard
    </a>

    <?php $role = session('role'); ?>

    <?php if ($role === 'superAdmin'): ?>
        <div class="sidebar-heading">Management</div>
        <a href="<?= base_url('coaching_enquiry') ?>"><i class="fas fa-envelope-open-text"></i> Coaching Enquiry</a>
        <a href="<?= base_url('batch_enquiry') ?>"><i class="fas fa-users"></i> Batch Enquiry</a>
        <a href="<?= base_url('court_response') ?>"><i class="fas fa-calendar-check"></i> Court Response</a>
        <a href="<?= base_url('sport') ?>"><i class="fas fa-dumbbell"></i> Sports</a>
        <a href="<?= base_url('admin_coach') ?>"><i class="fas fa-chalkboard-teacher"></i> Coaches</a>
        <a href="<?= base_url('students') ?>"><i class="fas fa-user-graduate"></i> Students</a>
        <a href="<?= base_url('contactus') ?>"><i class="fas fa-address-card"></i> Contact Form</a>
        <a href="<?= base_url('fees_module') ?>"><i class="fas fa-money-bill-wave"></i> Fees</a>
        <a href="<?= base_url('admin/categories') ?>"><i class="fas fa-folder-open"></i> Categories</a>
        <a href="<?= base_url('admin/blogs') ?>"><i class="fas fa-blog"></i> Blogs</a>
        <a href="<?= base_url('create_qr') ?>"><i class="fas fa-qrcode"></i> Generate QR</a>
        <a href="<?= base_url('issue_pass') ?>"><i class="fas fa-id-card"></i> Issue Pass</a>
        <a href="<?= base_url('security-gate') ?>"><i class="fas fa-shield-alt"></i> Verify Pass</a>
        <a href="<?= base_url('visitor_pass') ?>"><i class="fas fa-shield-alt"></i> Generate Visitor Pass</a>
        <a href="<?= base_url('visitor_pass_list') ?>"><i class="fas fa-shield-alt"></i> Visitor List</a>
        <a href="<?= base_url('admin/blocked-slots') ?>"><i class="fas fa-shield-alt"></i> Blocked Slots</a>
        <a href="<?= base_url('notification') ?>"><i class="fas fa-bell"></i> Send Notification</a>
        <div class="sidebar-heading">CMS</div>
        <a href="<?= base_url('cms') ?>"><i class="fas fa-edit"></i> CMS Management</a>

    <?php elseif ($role === 'admin'): ?>
        <div class="sidebar-heading">Admin Panel</div>
        <a href="<?= base_url('coaching_enquiry') ?>"><i class="fas fa-envelope-open-text"></i> Coaching Enquiry</a>
        <a href="<?= base_url('admin_coach') ?>"><i class="fas fa-chalkboard-teacher"></i> Coaches</a>
        <a href="<?= base_url('sport') ?>"><i class="fas fa-dumbbell"></i> Sports</a>
        <a href="<?= base_url('students') ?>"><i class="fas fa-user-graduate"></i> Students</a>
        <a href="<?= base_url('fees_module') ?>"><i class="fas fa-money-check-alt"></i> Fees</a>
        <a href="<?= base_url('tournament') ?>"><i class="fas fa-calendar-alt"></i> Events Pass</a>
        <a href="<?= base_url('issue_pass') ?>"><i class="fas fa-id-card"></i> Issue Pass</a>
        <a href="<?= base_url('admin/categories') ?>"><i class="fas fa-folder-open"></i> Categories</a>
        <a href="<?= base_url('admin/blogs') ?>"><i class="fas fa-blog"></i> Blogs</a>
        <a href="<?= base_url('visitor_pass') ?>"><i class="fas fa-shield-alt"></i> Generate Visitor Pass</a>
        <a href="<?= base_url('visitor_pass_list') ?>"><i class="fas fa-shield-alt"></i> Visitor List</a>
        <a href="<?= base_url('notification') ?>"><i class="fas fa-bell"></i> Send Notification</a>
        <a href="<?= base_url('admin/blocked-slots') ?>"><i class="fas fa-shield-alt"></i> Blocked Slots</a>
        <div class="sidebar-heading">CMS</div>
        <a href="<?= base_url('cms') ?>"><i class="fas fa-edit"></i> CMS Management</a>

    <?php elseif ($role === 'coach'): ?>
        <div class="sidebar-heading">Coach Panel</div>
        <a href="<?= base_url('coaching_enquiry') ?>"><i class="fas fa-envelope-open-text"></i> Coaching Enquiry</a>
        <a href="<?= base_url('students') ?>"><i class="fas fa-user-graduate"></i> Students</a>
        <!--<a href="#"><i class="fas fa-chart-line"></i> Upload Performance</a>-->
        <a href="<?= base_url('coach/attendance')?>"><i class="fas fa-user-check"></i> Mark Attendance</a>
        <!--<a href="#"><i class="fas fa-bell"></i> Notify Admin</a>-->
        <a href="<?= base_url('coach/scan_attendance')?>"><i class="fas fa-qrcode"></i> Scan</a>
        <a href="<?= base_url('markfees') ?>"><i class="fas fa-rupee-sign"></i> Mark Fees</a>

    <?php elseif ($role === 'user'): ?>
        <div class="sidebar-heading">User Panel</div>
        <a href="<?= base_url('sport_list') ?>"><i class="fas fa-dumbbell"></i> View Sports</a>
        <a href="<?= base_url('feedback_view') ?>"><i class="fas fa-comments"></i> Feedback</a>
        <a href="<?= base_url('booked_court_response') ?>"><i class="fas fa-calendar-check"></i> Court Bookings</a>
        <a href="<?= base_url('my-enrollments') ?>"><i class="fas fa-book-open"></i> Enrollments</a>
        <a href="<?= base_url('student_parents') ?>"><i class="fas fa-users"></i> Students / Parents</a>
        <a href="<?= base_url('event_pass') ?>"><i class="fas fa-ticket-alt"></i> Entry Pass</a>
        <a href="<?= base_url('/student/attendance/calendar') ?>"><i class="fas fa-calendar-alt"></i> Attendance Sheet</a>

    <?php elseif ($role === 'security'): ?>
        <div class="sidebar-heading">Security Panel</div>
        <a href="<?= base_url('security-gate') ?>"><i class="fas fa-shield-alt"></i> Verify Pass</a>
        <a href="<?= base_url('visitor_pass') ?>"><i class="fas fa-shield-alt"></i> Generate Visitor Pass</a>
    <?php endif; ?>

    <div class="sidebar-heading">Account</div>
    <a href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>


    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
           
            <!-- Additional Sections -->
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        // Example Chart Data
        const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
        new Chart(enrollmentCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($enrollmentLabels ?? ['Jan','Feb','Mar','Apr','May']) ?>,
                datasets: [{
                    label: 'Enrollments',
                    data: <?= json_encode($enrollmentData ?? [5,10,8,12,15]) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true } }
            }
        });

        const coachingCtx = document.getElementById('coachingChart').getContext('2d');
        new Chart(coachingCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($coachingLabels ?? ['Jan','Feb','Mar','Apr','May']) ?>,
                datasets: [{
                    label: 'Coaching Enquiries',
                    data: <?= json_encode($coachingData ?? [3,7,5,10,6]) ?>,
                    backgroundColor: 'rgba(255, 206, 86, 0.2)',
                    borderColor: 'rgba(255, 206, 86, 1)',
                    borderWidth: 2,
                    tension: 0.4
                }]
            },
            options: { responsive: true }
        });
    </script>
</body>

</html>
