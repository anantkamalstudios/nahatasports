<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card w-100">
        <div class="card-header">
            <h3 class="mb-0">Edit Event</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_event/' . $event['id']) ?>" method="post" id="editEventForm"
                class="w-100">
                <?= csrf_field() ?>

                <!-- Title -->
                <div class="mb-4">
                    <label for="title" class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="<?= esc($event['title']) ?>"
                        required>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="5"
                        required><?= esc($event['description']) ?></textarea>
                </div>

                <!-- Button Title -->
                <div class="mb-4">
                    <label for="btn_title" class="form-label fw-semibold">Button Title</label>
                    <input type="text" name="btn_title" id="btn_title" class="form-control"
                        value="<?= esc($event['btn_title']) ?>" placeholder="Button Title (e.g., View Details)">
                </div>

                <!-- Button URL -->
                <div class="mb-4">
                    <label for="btn_url" class="form-label fw-semibold">Button URL</label>
                    <input type="url" name="btn_url" id="btn_url" class="form-control"
                        value="<?= esc($event['btn_url']) ?>" placeholder="Button URL (e.g., https://...)">
                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2 flex-wrap mt-4">
                    <button type="submit" class="btn btn-success flex-grow-1">Update Event</button>
                    <a href="<?= base_url('events') ?>" class="btn btn-outline-secondary flex-grow-1 text-center">Back
                        to All Events</a>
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