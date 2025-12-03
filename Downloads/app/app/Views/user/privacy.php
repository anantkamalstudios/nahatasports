<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77;">Privacy & Policy</h1>
        <div class="row g-4">
            <?php if (!empty($privacy) && is_array($privacy)) : ?>
            <?php foreach ($privacy as $item) : ?>
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-start">
                        <h5 class="card-title fw-bold"><?= esc($item['title']) ?></h5>
                        <div class="card-text"><?= $item['content'] ?></div>
                    </div>
                </div>
            </div>

            <?php endforeach; ?>
            <?php else : ?>
            <p>No privacy policies found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>