<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card w-100">
        <div class="card-header">
            <h3 class="mb-0">Add FAQ</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('save_faq') ?>" method="post" enctype="multipart/form-data" id="addFaqForm"
                class="w-100">
                <?= csrf_field() ?>

                <!-- Question -->
                <div class="mb-4">
                    <label for="question" class="form-label fw-semibold">Question</label>
                    <input type="text" name="question" id="question" class="form-control"
                        placeholder="Enter FAQ question" required>
                </div>

                <!-- Answer -->
                <div class="mb-4">
                    <label for="answer" class="form-label fw-semibold">Answer</label>
                    <input type="text" name="answer" id="answer" class="form-control" placeholder="Enter FAQ answer"
                        required>
                </div>

                <!-- Status -->
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="status" id="status" value="1" checked>
                    <label class="form-check-label fw-semibold" for="status">
                        Active
                    </label>
                </div>

                <!-- Submit -->
                <div class="d-flex gap-2 flex-wrap mt-4">
                    <button type="submit" class="btn btn-success flex-grow-1">Add FAQ</button>
                    <a href="<?= base_url('faqs') ?>" class="btn btn-outline-secondary flex-grow-1 text-center">Back to
                        List</a>
                </div>

                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success mt-3" role="alert"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger mt-3" role="alert"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>