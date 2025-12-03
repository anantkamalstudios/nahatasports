<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card w-100">
        <div class="card-header">
            <h3 class="mb-0">Add Event</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('save_event') ?>" method="post" enctype="multipart/form-data" id="addEventForm"
                class="w-100">
                <?= csrf_field() ?>

                <!-- Title -->
                <div class="mb-4">
                    <label for="title" class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Event Title" required>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="5"
                        placeholder="Event Description" required></textarea>
                </div>

                <!-- Button Title -->
                <div class="mb-4">
                    <label for="btn_title" class="form-label fw-semibold">Button Title</label>
                    <input type="text" name="btn_title" id="btn_title" class="form-control" placeholder="Button Title"
                        required>
                </div>

                <!-- Button URL -->
                <div class="mb-4">
                    <label for="btn_url" class="form-label fw-semibold">Button URL</label>
                    <input type="url" name="btn_url" id="btn_url" class="form-control" placeholder="https://..."
                        required>
                </div>

                <!-- Submit Button -->
                <div class="d-flex gap-2 flex-wrap mt-3">
                    <button type="submit" class="btn btn-success flex-grow-1">Add Event</button>
                    <button type="reset" class="btn btn-secondary flex-grow-1">Clear</button>
                    <button type="button" class="btn btn-outline-dark flex-grow-1"
                        onclick="history.back();">Back</button>
                </div>

                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success mt-3" role="alert">
                    <?= session()->getFlashdata('success') ?>
                </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger mt-3" role="alert">
                    <?= session()->getFlashdata('error') ?>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>