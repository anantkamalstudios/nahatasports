<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<section class="py-5">
    <div class="container">
        <h1 class="text-center fw-bold" style="color: #302D77;">Thank you for your booking</h1>


        <h5 class="text-center fw-bold" style="color: #302D77;"><?= esc($status) ?></h5>
        <p class="text-center">We have recieved your booking request. We will process and verify your booking details
            and contact you on the
            given mobile number.</p>

</section>
<?= $this->endSection() ?>