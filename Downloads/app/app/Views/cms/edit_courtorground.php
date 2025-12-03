<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header">
            <h3>Edit Court or Ground</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_courtorground/' . $court['id']) ?>" method="post"
                enctype="multipart/form-data" id="updateCourtForm">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= esc($court['name']) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="4"
                        required><?= esc($court['description']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Image</label><br>
                    <img src="<?= base_url($court['image']) ?>" alt="Current Image" style="width: 200px;"
                        class="mb-2 border rounded">
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label fw-semibold">Upload New Image (optional)</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label for="booking_url" class="form-label fw-semibold">Booking URL</label>
                    <input type="url" name="booking_url" id="booking_url" class="form-control"
                        value="<?= esc($court['booking_url']) ?>" required>
                </div>

                <div class="d-flex gap-2 flex-wrap mt-3">
                    <button type="submit" class="btn btn-success">Update Court or Ground</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                    <button type="button" class="btn btn-outline-dark" onclick="history.back();">Back</button>
                </div>

                <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success mt-3"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>