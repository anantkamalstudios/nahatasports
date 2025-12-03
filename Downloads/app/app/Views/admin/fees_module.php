<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fa-solid fa-money-bill-wave"></i> Office Admin Dashboard</h3>
        <span class="badge bg-danger fs-6">
            <i class="fa-solid fa-bell"></i> <?= esc($pendingCount ?? 0) ?> Pending
        </span>
    </div>

    <!-- Stats Cards -->
    <div class="row text-center mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-warning h-100">
                <div class="card-body">
                    <i class="fa-regular fa-clock text-warning fs-3"></i>
                    <h5 class="mt-2"><?= esc($pendingCount ?? 0) ?></h5>
                    <p class="text-muted mb-0">Pending Confirmations</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-success h-100">
                <div class="card-body">
                    <i class="fa-solid fa-check-circle text-success fs-3"></i>
                    <h5 class="mt-2"><?= esc($confirmedToday ?? 0) ?></h5>
                    <p class="text-muted mb-0">Confirmed Today</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-primary h-100">
                <div class="card-body">
                    <i class="fa-solid fa-users text-primary fs-3"></i>
                    <h5 class="mt-2"><?= esc($totalRecords ?? 0) ?></h5>
                    <p class="text-muted mb-0">Total Students</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Awaiting Confirmation -->
    <h5 class="mb-3"><i class="fa-regular fa-bell"></i> Payments Awaiting Confirmation</h5>

    <div class="list-group" id="studentList">
        <?php if(!empty($studentsData)): ?>
            <?php foreach($studentsData as $item):
                $student = $item['student'] ?? [];
                $fee     = $item['fee'] ?? [];
                $coach   = $item['coachName'] ?? 'N/A';
                $pass    = $item['gatePass'] ?? null;
            ?>
            <div class="list-group-item list-group-item-action mb-3 shadow-sm rounded">
                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <!-- Student info -->
                    <div class="d-flex align-items-center">
                        <img src="<?= base_url('public/uploads/students/' . ($student['student_photo'] ?? 'default.webp')) ?>" 
                             alt="Student Photo" class="rounded-circle me-3" style="width:60px; height:60px; object-fit:cover;">
                        <div>
                            <h6 class="mb-1"><?= esc($student['name'] ?? '-') ?></h6>
                            <small class="text-muted">
                                DOB: <?= esc($student['dob'] ?? '-') ?> • 
                                Blood Group: <?= esc($student['blood_group'] ?? '-') ?>
                            </small><br>
                            <small>
                                Parent: <?= esc($student['phone'] ?? '-') ?> • 
                                WhatsApp: <a href="https://wa.me/<?= esc($student['parent_contact'] ?? '-') ?>" target="_blank">
                                    <i class="fab fa-whatsapp text-success"></i>
                                </a>
                            </small><br>
                            <small>
                                ID: <?= esc($student['id_card'] ?? '-') ?> • 
                                Fee Amount: ₹<?= esc($fee['amount'] ?? '0') ?> •
                                Fee Due: <?= esc($fee['end_date'] ?? '-') ?>
                            </small>
                        </div>
                    </div>

                    <!-- Right side: Fee & Actions -->
                    <div class="text-end mt-2 mt-md-0">
                        <h5 class="text-success">₹<?= esc($fee['amount'] ?? '0') ?></h5>
                        <small class="text-muted d-block">
                            Marked by Coach <?= esc($coach) ?><br>
                            on <?= esc($fee['created_at'] ?? '-') ?>
                        </small>

                        <!-- Admin actions -->
                        <?php if(!empty($fee) && ($fee['admin_status'] ?? 'pending') === 'pending'): ?>
                            <form action="<?= base_url('admin/feesmodule/approve/'.$fee['id']) ?>" method="post" class="approve-form d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-success mt-2">
                                    <i class="fa-solid fa-check"></i> Approve
                                </button>
                            </form>
                            <form action="<?= base_url('admin/feesmodule/reject/'.$fee['id']) ?>" method="post" class="reject-form d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-danger mt-2">
                                    <i class="fa-solid fa-times"></i> Reject
                                </button>
                            </form>
                        
                        <?php elseif(!empty($fee) && $fee['admin_status'] === 'approved'): ?>
                            <span class="badge bg-success mt-2">Approved by Admin</span>
                            <?php if($pass): ?>
                                <div class="mt-2">
                                    <span class="badge bg-primary">Gate Pass Issued</span><br>
                                    <img src="<?= esc($pass['qr_code']) ?>" alt="QR Code" class="img-thumbnail mt-2" style="max-width:120px;">
                                    <br><small class="text-muted">Valid until <?= esc($pass['valid_until']) ?></small>
                                </div>
                            <?php endif; ?>

                        <?php elseif(!empty($fee) && $fee['admin_status'] === 'rejected'): ?>
                            <span class="badge bg-danger mt-2">Rejected by Admin</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">No students or fees available.</div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if(isset($pager) && $pager->getPageCount() > 1): ?>
        <nav aria-label="Page navigation">
            <?= $pager->links('default', 'bootstrap5') ?>
        </nav>
    <?php endif; ?>

</div>


<!-- SweetAlert + AJAX -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.approve-form, .reject-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        let url = this.action;
        let formData = new FormData(this);

        fetch(url, {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: data.message,
                    confirmButtonColor: '#198754'
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'Something went wrong',
                    confirmButtonColor: '#dc3545'
                });
            }
        })
        .catch(() => {
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: 'Failed to process request',
                confirmButtonColor: '#dc3545'
            });
        });
    });
});
</script>

<?= $this->endSection() ?>
