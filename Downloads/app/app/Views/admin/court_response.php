<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
    /* Pagination Container */
.pagination {
    display: flex;
    justify-content: center;
    padding-left: 0;
    list-style: none;
    border-radius: 0.25rem;
    margin-top: 1rem;
}

/* Pagination Item */
.pagination li {
    margin: 0 3px;
}

/* Pagination Link */
.pagination li a {
    display: block;
    padding: 8px 14px;
    color: #342C77; /* Primary color */
    text-decoration: none;
    background-color: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
    transition: all 0.3s ease;
}

/* Hover Effect */
.pagination li a:hover {
    background-color: #4B3FA3;
    color: #fff;
    border-color: #4B3FA3;
}

/* Active Page */
.pagination li.active a {
    background-color: #342C77;
    color: #fff;
    border-color: #342C77;
    pointer-events: none;
}

/* Disabled State */
.pagination li.disabled a {
    color: #6c757d;
    pointer-events: none;
    background-color: #fff;
    border-color: #dee2e6;
}

/* Next/Previous arrows */
.pagination li a span[aria-hidden="true"] {
    font-weight: bold;
}

</style>
<section id="enquiry-table-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Coaching Enquiries</h3>
            <!-- Optional: Add Enquiry Button -->
            <!-- <a class="btn btn-primary" href="<?= base_url('add_enquiry') ?>">Add Enquiry</a> -->
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <div class="table-responsive">
                    <?php if (!empty($bookings)) : ?>
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Transaction ID</th>
                                <th>Booked By</th>
                                <th>Date</th>
                                <th>Court Name</th>
                                <th>online_paid</th>
                                <th>cash_pending</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $index => $booking) : ?>
                            <tr>
                                <td><?= esc($index + 1) ?></td>
                                <td><?= esc($booking['transaction_id']) ?></td>
                                <td><?= esc($booking['booked_by']) ?></td>
                                <td><?= esc($booking['selected_date']) ?></td>
                                <td><?= esc($booking['court_name']) ?></td>
                                <td>₹<?= esc($booking['online_paid']) ?></td>
                                <td>₹<?= esc($booking['cash_pending']) ?></td>
                                <td>₹<?= esc($booking['amount']) ?></td>
                                <td><?= esc($booking['status'] ?? 'pending') ?></td>
                                <td>
                                    <?php if ($booking['status'] === 'pending') : ?>
                                    <a href="<?= base_url('court_response/set_status/' . $booking['id'] . '/approved') ?>"
                                        class="btn btn-success btn-sm"><i class="fas fa-check"></i></a>
                                    <a href="<?= base_url('court_response/set_status/' . $booking['id'] . '/disapproved') ?>"
                                        class="btn btn-danger btn-sm"><i class="fas fa-times"></i></a>
                                    <?php endif; ?>

                                    <?php if ($booking['status'] === 'approved') : ?>
                                    <a href="<?= base_url('court_response/set_status/' . $booking['id'] . '/disapproved') ?>"
                                        class="btn btn-danger btn-sm"><i class="fas fa-times"></i></a>
                                    <a href="<?= base_url('court_response/set_status/' . $booking['id'] . '/complete') ?>"
                                        class="btn btn-success btn-sm"><i class="fa-solid fa-check-double"></i></a>
                                    <?php endif; ?>

                                    <?php if ($booking['status'] === 'disapproved') : ?>
                                    <a href="<?= base_url('court_response/set_status/' . $booking['id'] . '/approved') ?>"
                                        class="btn btn-success btn-sm"><i class="fas fa-check"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?= $pager->links() ?>
                    <?php else : ?>
                    <p>No bookings found.</p>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>