<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header">
            <h3>Add New Hero Slide</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('save_hero') ?>" method="post" enctype="multipart/form-data" id="addHeroForm">
                <?= csrf_field() ?>

                <div class="row">
                    <!-- Slide Background Image -->
                    <div class="col-md-6 mb-3">
                        <label for="slide_image" class="form-label fw-semibold">Background Image</label>
                        <input id="slide_image" name="slide_image" type="file" accept="image/*" class="form-control"
                            required>
                    </div>

                    <!-- Slide Title -->
                    <div class="col-md-6 mb-3">
                        <label for="slide_title" class="form-label fw-semibold">Title</label>
                        <input type="text" name="slide_title" id="slide_title" class="form-control"
                            placeholder="Slide Title" required>
                    </div>
                </div>

                <div class="row">
                    <!-- Slide Description -->
                    <div class="col-md-12 mb-3">
                        <label for="slide_description" class="form-label fw-semibold">Description</label>
                        <textarea name="slide_description" id="slide_description" rows="3" class="form-control"
                            placeholder="Slide description" required></textarea>
                    </div>
                </div>

                <div class="row">
                    <!-- Button 1 Text -->
                    <div class="col-md-6 mb-3">
                        <label for="button1_text" class="form-label fw-semibold">Button 1 Text</label>
                        <input type="text" name="button1_text" id="button1_text" class="form-control"
                            placeholder="Button 1 Text" required>
                    </div>

                    <!-- Button 1 URL -->
                    <div class="col-md-6 mb-3">
                        <label for="button1_url" class="form-label fw-semibold">Button 1 URL</label>
                        <input type="url" name="button1_url" id="button1_url" class="form-control"
                            placeholder="Button 1 URL" required>
                    </div>
                </div>

                <div class="row">
                    <!-- Button 2 Text -->
                    <div class="col-md-6 mb-3">
                        <label for="button2_text" class="form-label fw-semibold">Button 2 Text</label>
                        <input type="text" name="button2_text" id="button2_text" class="form-control"
                            placeholder="Button 2 Text" required>
                    </div>

                    <!-- Button 2 URL -->
                    <div class="col-md-6 mb-3">
                        <label for="button2_url" class="form-label fw-semibold">Button 2 URL</label>
                        <input type="url" name="button2_url" id="button2_url" class="form-control"
                            placeholder="Button 2 URL" required>
                    </div>
                </div>

                <!-- Form Buttons -->
                <div class="form-buttons d-flex gap-2 flex-wrap mt-3">
                    <button type="submit" class="btn btn-success">Add Slide</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                    <button type="button" class="btn btn-outline-dark" onclick="history.back();">Back</button>
                </div>

                <!-- Flash Success -->
                <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success mt-3"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>