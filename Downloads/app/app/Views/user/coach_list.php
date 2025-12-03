<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>
<section class="py-5 bg-light">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77;"><?= esc($sport['sport_name'] ?? 'Unknown Sport') ?>
        </h1>

        <div class="row g-4">
            <?php if (!empty($coaches)): ?>
            <?php foreach ($coaches as $coach): ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-6">
                <div class="card custom-card h-100 shadow rounded-4 text-center p-4"
                    style="border-left: 6px solid #342C77;">
                    <?php if (!empty($coach['image']) && file_exists('uploads/coaches/' . $coach['image'])): ?>
                    <img src="<?= base_url('uploads/coaches/' . $coach['image']) ?>" alt="Coach Image"
                        class="card-img-top mx-auto rounded-circle mb-3 shadow"
                        style="width: 120px; height: 120px; object-fit: cover;">
                    <?php else: ?>
                    <img src="<?= base_url('assets/images/no-user.jpg') ?>" alt="No User"
                        class="card-img-top mx-auto rounded-circle mb-3 shadow"
                        style="width: 120px; height: 120px; object-fit: cover;">
                    <?php endif; ?>

                    <div class="card-body p-0">
                        <h5 class="card-title fw-bold mb-2" style="color: #302D77;"><?= esc($coach['name']) ?></h5>
                        <p class="mb-1" style="font-size: 15px;"><strong>Price:</strong> ₹<?= esc($coach['price']) ?>
                        </p>
                        <?php  $days = explode(',', $coach['availability']);  ?>
                        <p class="mb-1" style="font-size: 15px;">
                            <strong>Availability:</strong>
                            <?php foreach ($days as $day): ?>
                            <span class="badge bg-success rounded-pill me-1 mb-1"><?= trim(esc($day)) ?></span>
                            <?php endforeach; ?>
                        </p>

                        <p class="mb-3" style="font-size: 15px;"><strong>Ground:</strong> <?= esc($coach['ground']) ?>
                        </p>

                        <?php $session = session(); ?>

                        <?php if ($session->has('user_id')): ?>
                        <!-- User is logged in: normal link -->
                        <a href="<?= site_url('instant_enquiry/' . $coach['id']) ?>"
                            class="btn btn-primary rounded-pill px-4 shadow-sm"
                            style="background-color: #302D77; border: none;">
                            Instant Enquiry
                        </a>
                        <?php else: ?>
                        <!-- Not logged in: button opens modal -->
                        <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal"
                            data-bs-target="#loginModal" style="background-color: #302D77; border: none;">
                            Instant Enquiry
                        </button>
                        <?php endif; ?>



                    </div>
                </div>
            </div>

            <?php endforeach; ?>
            <?php else: ?>
        </div>

        <p>No coaches found for this sport.</p>
        <?php endif; ?>
    </div>
</section>
<?php if (session()->getFlashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '<?= session()->getFlashdata('success') ?>',
    timer: 3000,
    timerProgressBar: true,
    showConfirmButton: false
});
</script>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '<?= session()->getFlashdata('error') ?>',
    timer: 3000,
    timerProgressBar: true,
    showConfirmButton: false
});
</script>
<?php endif; ?>



<?= $this->endSection() ?>