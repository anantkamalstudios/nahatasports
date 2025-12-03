<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
.dashboard-card {
    padding: 20px;
    border-radius: 10px;
    background-color: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}
.dashboard-card:hover { transform: translateY(-5px); }
.dashboard-card h2 { font-size: 2rem; margin-top: 10px; }
.dashboard-card i { display: block; }
</style>

<?php
$db = \Config\Database::connect();
$role = session('role');
$userId = session('user_id');

// ===== COMMON DATA ===== //
$totalStudents = $db->query("SELECT COUNT(*) AS total_students FROM users WHERE role = 'user'")->getRow()->total_students;
$totalCoaches  = $db->query("SELECT COUNT(*) AS total_coach FROM coaches")->getRow()->total_coach;
$totalContacts = $db->query("SELECT COUNT(*) AS contacts FROM contacts")->getRow()->contacts;
$totalCoaching = $db->query("
    SELECT COUNT(enquiries.id) AS total_coaching
    FROM enquiries
    INNER JOIN coaches ON coaches.id = enquiries.coach_id
    INNER JOIN sports ON sports.id = coaches.sport_id
    INNER JOIN users ON users.id = enquiries.user_id
")->getRow()->total_coaching;

$paymentData = $db->query("
    SELECT 
        COALESCE(SUM(online_paid), 0) AS total_online,
        COALESCE(SUM(cash_pending), 0) AS total_cash
    FROM book_curt
")->getRow();

$totalOnline = $paymentData->total_online ?? 0;
$totalCash   = $paymentData->total_cash ?? 0;

// ===== COACH-SPECIFIC DATA ===== //
if ($role === 'coach') {
    // Students enrolled under this coach
    $coachStudents = $db->query("
        SELECT COUNT(*) AS total_students
        FROM users
        WHERE id = ?", [$userId])->getRow()->total_students;

    // Pending enquiries for this coach
    $pendingEnquiries = $db->query("
        SELECT COUNT(*) AS total_pending
        FROM enquiries
        WHERE coach_id = ?", [$userId])->getRow()->total_pending;

  // Fees collected and pending (all cash)
    $feesData = $db->query("
        SELECT 
            COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) AS total_paid,
            COALESCE(SUM(CASE WHEN status = 'unpaid' THEN amount ELSE 0 END), 0) AS total_unpaid
        FROM student_fees
        WHERE coach_id = ?", [$userId]
    )->getRow();

    $totalPaidFees    = $feesData->total_paid ?? 0;
    $totalPendingFees = $feesData->total_unpaid ?? 0;

    // Pending fee count
    $pendingFees = $db->query("
        SELECT COUNT(*) AS total_pending_fees
        FROM student_fees
        WHERE coach_id = ? AND status = 'unpaid'", [$userId]
    )->getRow()->total_pending_fees ?? 0;

    // Admin status breakdown
    $statusResult = $db->query("
        SELECT admin_status, COUNT(*) AS total
        FROM student_fees
        WHERE coach_id = ?
          AND status IN ('paid', 'unpaid')
          AND admin_status IN ('approved', 'pending', 'rejected')
        GROUP BY admin_status
    ", [$userId])->getResult();

    $approvedCount = $pendingCount = $rejectedCount = 0;
    foreach ($statusResult as $row) {
        if ($row->admin_status === 'approved') $approvedCount = $row->total;
        elseif ($row->admin_status === 'pending') $pendingCount = $row->total;
        elseif ($row->admin_status === 'rejected') $rejectedCount = $row->total;
    }
}
// ===== USER DATA ===== //
if ($role === 'user') {
    // User enquiries
    $userEnquiries = $db->query("SELECT COUNT(*) AS total FROM enquiries WHERE user_id = ?", [$userId])->getRow()->total ?? 0;

    // Fees paid/unpaid for this user
    $userFeesData = $db->query("
        SELECT 
            COALESCE(SUM(CASE WHEN status='paid' THEN amount ELSE 0 END),0) AS paid,
            COALESCE(SUM(CASE WHEN status='unpaid' THEN amount ELSE 0 END),0) AS unpaid
        FROM student_fees
        WHERE student_id = ?", [$userId])->getRow();

    $userPaidFees = $userFeesData->paid ?? 0;
    $userPendingFees = $userFeesData->unpaid ?? 0;

    // Admin approval status
    $userStatusResult = $db->query("
        SELECT admin_status, COUNT(*) AS total
        FROM student_fees
        WHERE student_id = ?
          AND admin_status IN ('approved','pending','rejected')
        GROUP BY admin_status
    ", [$userId])->getResult();

    $userApprovedCount = $userPendingCount = $userRejectedCount = 0;
    foreach ($userStatusResult as $row) {
        if ($row->admin_status === 'approved') $userApprovedCount = $row->total;
        elseif ($row->admin_status === 'pending') $userPendingCount = $row->total;
        elseif ($row->admin_status === 'rejected') $userRejectedCount = $row->total;
    }
}
?>

<!-- ==================== SUPER ADMIN DASHBOARD ==================== -->
<?php if ($role === 'superAdmin'): ?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Total Students</h5>
            <h2><?= $totalStudents ?></h2>
            <i class="fas fa-user-graduate fa-2x text-primary mt-2"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Total Coaches</h5>
            <h2><?= $totalCoaches ?></h2>
            <i class="fas fa-chalkboard-teacher fa-2x text-info mt-2"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Coaching Enquiries</h5>
            <h2><?= $totalCoaching ?></h2>
            <i class="fas fa-envelope fa-2x text-success mt-2"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Contact Requests</h5>
            <h2><?= $totalContacts ?></h2>
            <i class="fas fa-address-book fa-2x text-danger mt-2"></i>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row mt-5">
    <div class="col-md-6">
        <div class="card p-3">
            <h5 class="text-center">Overview (Pie Chart)</h5>
            <canvas id="pieChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <h5 class="text-center">Growth (Bar Graph)</h5>
            <canvas id="barChart"></canvas>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-12">
        <div class="card p-3">
            <h5 class="text-center">Performance Trends (3D Line Chart)</h5>
            <canvas id="lineChart"></canvas>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-6 offset-md-3">
        <div class="card p-3">
            <h5 class="text-center">Payment Breakdown (Online vs Cash)</h5>
            <canvas id="paymentChart"></canvas>
        </div>
    </div>
</div>
<?php endif; ?>


<!-- ==================== ADMIN DASHBOARD ==================== -->
<?php if ($role === 'admin'): ?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Total Students</h5>
            <h2><?= $totalStudents ?></h2>
            <i class="fas fa-user-graduate fa-2x text-primary mt-2"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Total Coaches</h5>
            <h2><?= $totalCoaches ?></h2>
            <i class="fas fa-chalkboard-teacher fa-2x text-info mt-2"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Coaching Enquiries</h5>
            <h2><?= $totalCoaching ?></h2>
            <i class="fas fa-envelope fa-2x text-success mt-2"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Contact Requests</h5>
            <h2><?= $totalContacts ?></h2>
            <i class="fas fa-address-book fa-2x text-danger mt-2"></i>
        </div>
    </div>
</div>
<?php endif; ?>


<!-- ==================== COACH DASHBOARD ==================== -->
<?php if ($role === 'coach'): ?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Total Students Enrolled</h5>
            <h2><?= $coachStudents ?></h2>
            <i class="fas fa-user-graduate fa-2x text-primary mt-2"></i>
        </div>
    </div>
    <!--<div class="col-md-3">-->
    <!--    <div class="dashboard-card text-center">-->
    <!--        <h5>Total Pending Enquiries</h5>-->
    <!--        <h2><= $pendingEnquiries ?></h2>-->
    <!--        <i class="fas fa-envelope fa-2x text-warning mt-2"></i>-->
    <!--    </div>-->
    <!--</div>-->
  <div class="col-md-3">
    <div class="dashboard-card text-center">
        <h5>Total Fees Collected</h5>
        <h2>₹<?= number_format($totalPaidFees, 2) ?></h2>
        <i class="fas fa-money-bill fa-2x text-success mt-2"></i>
    </div>
</div>

<div class="col-md-3">
    <div class="dashboard-card text-center">
        <h5>Total Pending Fees</h5>
        <h2>₹<?= number_format($totalPendingFees, 2) ?></h2>
        <i class="fas fa-clock fa-2x text-warning mt-2"></i>
    </div>
</div>

<div class="col-md-3">
    <div class="dashboard-card text-center">
        <h5>Pending Fee Count</h5>
        <h2><?= $pendingFees ?></h2>
        <i class="fas fa-user-clock fa-2x text-danger mt-2"></i>
    </div>
</div>

    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Total Fees Pending</h5>
            <h2><?= $pendingFees ?> Student(s)</h2>
            <i class="fas fa-money-bill-wave fa-2x text-danger mt-2"></i>
        </div>
    </div>
</div>

<!-- Coach Charts -->
<div class="row mt-5">
    <div class="col-md-6">
        <div class="card p-3">
            <h5 class="text-center">Fees Breakdown (Paid vs Pending)</h5>
            <canvas id="coachPaymentChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <h5 class="text-center">Admin Fee Status (Approved / Pending / Rejected)</h5>
            <canvas id="adminStatusChart"></canvas>
        </div>
    </div>
</div>
<script>
// ===== Coach Fees Chart (Paid vs Pending) =====
new Chart(document.getElementById('coachPaymentChart'), {
    type: 'doughnut',
    data: {
        labels: ['Paid Fees', 'Pending Fees'],
        datasets: [{
            data: [<?= $totalPaidFees ?>, <?= $totalPendingFees ?>],
            backgroundColor: ['#28a745', '#dc3545'],
            hoverOffset: 10
        }]
    },
    options: {
        plugins: {
            legend: { position: 'bottom' },
            title: {
                display: true,
                text: 'Fees Collection Status (Cash Payments)'
            }
        }
    }
});

new Chart(document.getElementById('adminStatusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Approved', 'Pending', 'Rejected'],
        datasets: [{
            data: [<?= $approvedCount ?>, <?= $pendingCount ?>, <?= $rejectedCount ?>],
            backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
            hoverOffset: 10
        }]
    },
    options: {
        plugins: {
            legend: { position: 'bottom' },
            title: {
                display: true,
                text: 'Admin Status of Student Fees'
            }
        }
    }
});
</script>
<?php endif; ?>
<!-- ================= USER DASHBOARD ================= -->
<?php if ($role === 'user'): ?>
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>My Enquiries</h5>
            <h2><?= $userEnquiries ?></h2>
            <i class="fas fa-envelope fa-2x text-info mt-2"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Fees Paid</h5>
            <h2>₹<?= number_format($userPaidFees, 2) ?></h2>
            <i class="fas fa-money-bill fa-2x text-success mt-2"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="dashboard-card text-center">
            <h5>Pending Fees</h5>
            <h2>₹<?= number_format($userPendingFees, 2) ?></h2>
            <i class="fas fa-clock fa-2x text-warning mt-2"></i>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-6 offset-md-3">
        <div class="card p-3">
            <h5 class="text-center">My Payment Status</h5>
            <canvas id="userPaymentChart"></canvas>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-6 offset-md-3">
        <div class="card p-3">
            <h5 class="text-center">Admin Fee Status</h5>
            <canvas id="userAdminStatusChart"></canvas>
        </div>
    </div>
</div>
<script>
new Chart(document.getElementById('userPaymentChart'), {
    type: 'doughnut',
    data: {
        labels: ['Paid Fees', 'Pending Fees'],
        datasets: [{
            data: [<?= $userPaidFees ?>, <?= $userPendingFees ?>],
            backgroundColor: ['#28a745', '#dc3545'],
            hoverOffset: 10
        }]
    },
    options: {
        plugins: {
            legend: { position: 'bottom' },
            title: {
                display: true,
                text: 'My Payment Status'
            }
        }
    }
});

new Chart(document.getElementById('userAdminStatusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Approved', 'Pending', 'Rejected'],
        datasets: [{
            data: [<?= $userApprovedCount ?>, <?= $userPendingCount ?>, <?= $userRejectedCount ?>],
            backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
            hoverOffset: 10
        }]
    },
    options: {
        plugins: {
            legend: { position: 'bottom' },
            title: {
                display: true,
                text: 'Admin Fee Approval Status'
            }
        }
    }
});
</script>

<?php endif; ?>

<!-- ==================== CHARTS FOR SUPERADMIN ==================== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const totalStudents = <?= $totalStudents ?>;
const totalCoaches = <?= $totalCoaches ?>;
const totalCoaching = <?= $totalCoaching ?>;
const totalContacts = <?= $totalContacts ?>;
const totalOnline = <?= $totalOnline ?>;
const totalCash = <?= $totalCash ?>;

if (document.getElementById('pieChart')) {
    new Chart(document.getElementById('pieChart'), {
        type: 'pie',
        data: {
            labels: ['Students', 'Coaches', 'Enquiries', 'Contacts'],
            datasets: [{
                data: [totalStudents, totalCoaches, totalCoaching, totalContacts],
                backgroundColor: ['#007bff', '#17a2b8', '#28a745', '#dc3545']
            }]
        }
    });
}

if (document.getElementById('barChart')) {
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: ['Students', 'Coaches', 'Enquiries', 'Contacts'],
            datasets: [{
                label: 'Total Count',
                data: [totalStudents, totalCoaches, totalCoaching, totalContacts],
                backgroundColor: ['#007bff', '#17a2b8', '#28a745', '#dc3545']
            }]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });
}

if (document.getElementById('lineChart')) {
    const ctx = document.getElementById('lineChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(0, 123, 255, 0.7)');
    gradient.addColorStop(1, 'rgba(0, 123, 255, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Q1', 'Q2', 'Q3', 'Q4'],
            datasets: [{
                label: 'Performance Metrics',
                data: [totalStudents, totalCoaches, totalCoaching, totalContacts],
                backgroundColor: gradient,
                borderColor: '#007bff',
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointBackgroundColor: '#007bff'
            }]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });
}

if (document.getElementById('paymentChart')) {
    new Chart(document.getElementById('paymentChart'), {
        type: 'doughnut',
        data: {
            labels: ['Online Payments', 'Cash Payments'],
            datasets: [{
                data: [totalOnline, totalCash],
                backgroundColor: ['#28a745', '#ffc107']
            }]
        },
        options: {
            plugins: {
                legend: { position: 'bottom' },
                title: {
                    display: true,
                    text: 'Online vs Cash Payments (Overall)'
                }
            }
        }
    });
}
</script>


<?= $this->endSection() ?>
