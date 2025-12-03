<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card w-100">
        <div class="card-header">
            <h3 class="mb-0">Update Student/Parent Feature</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_studentparents/' . $studentparent['id']) ?>" method="post"
                id="updateFeatureForm" class="w-100">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="feature_text" class="form-label fw-semibold">Feature Text</label>
                    <input type="text" name="feature_text" id="feature_text" class="form-control"
                        value="<?= esc($studentparent['feature_text']) ?>" required>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-success flex-grow-1">Update Feature</button>
                    <button type="reset" class="btn btn-secondary flex-grow-1">Clear</button>
                    <button type="button" class="btn btn-outline-dark flex-grow-1"
                        onclick="history.back();">Back</button>
                </div>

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