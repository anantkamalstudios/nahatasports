<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77;">Equipment Rental</h1>

        <div class="row g-4">
            <?php if (!empty($equipment)): ?>
            <?php foreach ($equipment as $item): ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <a href="#" class="text-decoration-none">
                    <div class="card h-100 shadow rounded-4 text-center p-3">
                        <!-- <div class="card h-100 shadow rounded-4 text-center p-3" style="border-top: 4px solid #302D77;"> -->
                        <img src="<?= base_url(esc($item['image'])) ?>" alt="<?= esc($item['name']) ?>"
                            class="card-img-top mx-auto mb-3"
                            style="width: 250px; height: 250px; object-fit: cover; border-radius: 8px;">
                        <div class="card-body p-0">
                            <h5 class="card-title fw-bold mb-2" style="color: #302D77;">
                                <?= esc($item['name']) ?>
                            </h5>
                            <p class="mb-0 text-dark">Price: ₹<?= esc($item['price']) ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <p class="text-center">No equipment available.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>