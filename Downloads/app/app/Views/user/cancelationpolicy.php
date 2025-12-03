<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77;">Cancelation Policy</h1>
        <div class="row g-4">
            <?php if (!empty($cancelationpolicy) && is_array($cancelationpolicy)) : ?>
            <?php foreach ($cancelationpolicy as $item) : ?> <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-start">
                        <h2><?= esc($item['title']) ?></h2>
                        <div><?= $item['description'] ?></div>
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