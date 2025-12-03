<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold text-primary">About Us</h1>

        <?php if (!empty($about_us) && is_array($about_us)) : ?>
            <?php foreach ($about_us as $index => $item) : ?>
                <?php $isEven = ($index % 2 === 0); ?>

                <!-- Sinhagad Road Section -->
                <div class="row align-items-center mb-5">
                    <?php if ($isEven) : ?>
                        <div class="col-md-6">
                            <?php if (!empty($item['sinhagad_image'])) : ?>
                                <img src="<?= base_url('uploads/aboutus/' . $item['sinhagad_image']) ?>"
                                     alt="Sinhagad Road" 
                                     class="img-fluid rounded shadow-sm about-img">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h3 class="fw-bold text-primary mb-3">Sinhagad Road</h3>
                            <p class="text-muted"><?= $item['sinhagad_description'] ?></p>
                        </div>
                    <?php else : ?>
                        <div class="col-md-6 order-md-2">
                            <?php if (!empty($item['sinhagad_image'])) : ?>
                                <img src="<?= base_url('uploads/aboutus/' . $item['sinhagad_image']) ?>"
                                     alt="Sinhagad Road" 
                                     class="img-fluid rounded shadow-sm about-img">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 order-md-1">
                            <h3 class="fw-bold text-primary mb-3">Sinhagad Road</h3>
                            <p class="text-muted"><?= $item['sinhagad_description'] ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Gangadham Chouk Section -->
                <div class="row align-items-center mb-5">
                    <?php if (!$isEven) : ?>
                        <div class="col-md-6">
                            <?php if (!empty($item['gangadham_image'])) : ?>
                                <img src="<?= base_url('uploads/aboutus/' . $item['gangadham_image']) ?>"
                                     alt="Gangadham Chouk" 
                                     class="img-fluid rounded shadow-sm about-img">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <h3 class="fw-bold text-primary mb-3">Gangadham Chowk</h3>
                            <p class="text-muted"><?= $item['gangadham_description'] ?></p>
                        </div>
                    <?php else : ?>
                        <div class="col-md-6 order-md-2">
                            <?php if (!empty($item['gangadham_image'])) : ?>
                                <img src="<?= base_url('uploads/aboutus/' . $item['gangadham_image']) ?>"
                                     alt="Gangadham Chowk" 
                                     class="img-fluid rounded shadow-sm about-img">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 order-md-1">
                            <h3 class="fw-bold text-primary mb-3">Gangadham Chowk</h3>
                            <p class="text-muted"><?= $item['gangadham_description'] ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="text-center text-muted">No about us information found.</p>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
