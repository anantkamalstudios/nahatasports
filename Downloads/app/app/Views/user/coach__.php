<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77;">Nahata Sports Complex</h1>
        <div class="row g-4">
            <?php if (!empty($sports)): ?>
            <?php foreach ($sports as $sport): ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <a href="<?= site_url('coach_list/' . $sport['id']) ?>" class="text-decoration-none">
                    <div class="card custom-card h-100 shadow rounded-4 text-center p-3">
                        <img src="<?= base_url('uploads/sports/' . $sport['image']) ?>" class="card-img-top mx-auto"
                            alt="<?= esc($sport['sport_name']) ?>"
                            style="width: 120px; height: 120px; object-fit: contain;">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?= esc($sport['sport_name']) ?></h5>
                            <p class="mb-1 text-dark"><?= esc($sport['ground']) ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <p>No sports found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>


<?= $this->endSection() ?>