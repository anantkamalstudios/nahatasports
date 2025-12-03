<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header">
            <h3>Add Multi-Center</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('save_multicenter') ?>" method="post" enctype="multipart/form-data"
                id="addMultiCenterForm">
                <?= csrf_field() ?>

                <!-- Center Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Center Name</label>
                    <input type="text" name="name" id="name" class="form-control"
                        placeholder="e.g. Sinhagad Road, Gangadham Chowk" required>
                </div>

                <!-- Address -->
                <div class="mb-3">
                    <label for="address" class="form-label fw-semibold">Address</label>
                    <textarea name="address" id="address" class="form-control" rows="3"
                        placeholder="Full address here..." required></textarea>
                </div>

                <!-- Google Map Embed URL -->
                <div class="mb-3">
                    <label for="map_url" class="form-label fw-semibold">Google Map Embed URL</label>
                    <input type="url" name="map_url" id="map_url" class="form-control"
                        placeholder="https://www.google.com/maps/embed?..." required>
                </div>

                <!-- Sports Offered -->
                <div class="mb-3">
                    <label for="sports" class="form-label fw-semibold">Sports Offered</label>
                    <input type="text" name="sports" id="sports" class="form-control"
                        placeholder="Comma-separated e.g. Badminton, Swimming, Yoga" required>
                </div>

                <!-- Images Upload -->
                <div class="mb-3">
                    <label for="images" class="form-label fw-semibold">Upload Images</label>
                    <input type="file" name="images[]" id="images" class="form-control" accept="image/*" multiple
                        required>
                    <small class="text-muted">You can select multiple images</small>
                </div>

                <div class="d-flex gap-2 flex-wrap mt-3">
                    <button type="submit" class="btn btn-success">Add Multi-Center</button>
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