<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card w-100">
        <div class="card-header">
            <h3 class="mb-0">Update Testimonial</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('update_testimonial/' . $testimonial['id']) ?>" method="post"
                enctype="multipart/form-data" id="updateTestimonialForm" class="w-100">
                <?= csrf_field() ?>

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" id="name" class="form-control"
                        value="<?= esc($testimonial['name']) ?>" required>
                </div>

                <!-- Role -->
                <div class="mb-4">
                    <label for="role" class="form-label fw-semibold">Role</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="Parent" <?= ($testimonial['role'] == 'Parent') ? 'selected' : '' ?>>Parent
                        </option>
                        <option value="Student" <?= ($testimonial['role'] == 'Student') ? 'selected' : '' ?>>Student
                        </option>
                    </select>
                </div>

                <!-- Message -->
                <div class="mb-4">
                    <label for="message" class="form-label fw-semibold">Message</label>
                    <textarea name="message" id="message" class="form-control" rows="5"
                        required><?= esc($testimonial['message']) ?></textarea>
                </div>

                <!-- Photo Upload -->
                <div class="mb-4">
                    <label for="image" class="form-label fw-semibold">Photo (optional)</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">

                    <?php if (!empty($testimonial['image'])): ?>
                    <div class="mt-2">
                        <img src="<?= base_url('uploads/testimonials/' . $testimonial['image']) ?>"
                            alt="<?= esc($testimonial['name']) ?>" class="rounded-circle"
                            style="width: 100px; height: 100px; object-fit: cover;">
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2 flex-wrap mt-4">
                    <button type="submit" class="btn btn-success flex-grow-1">Update Testimonial</button>
                    <a href="<?= base_url('testimonials') ?>"
                        class="btn btn-outline-secondary flex-grow-1 text-center">Back to List</a>
                </div>

                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success mt-3" role="alert"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger mt-3" role="alert"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>