<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77;">Terms And Condition</h1>

        <?php if (!empty($termsandcondition) && is_array($termsandcondition)) : ?>
        <div class="card shadow-sm border-0">
            <div class="card-body text-start">
                <?php foreach ($termsandcondition as $item) : ?>
                <div class="mb-4">
                    <h5 class="fw-bold"><?= esc($item['title']) ?></h5>
                    <div><?= $item['description'] ?></div>
                </div>
                <?php if (end($termsandcondition) !== $item) : ?>
                <hr>
                <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else : ?>
        <p>No disclaimers found.</p>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>