<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Testimonials</h3>
            <a href="<?= base_url('add_testimonial') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Testimonial
            </a>
        </div>
        <div class="card-body">

            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Message</th>
                            <th>Photo</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($testimonials)) : ?>
                        <?php foreach ($testimonials as $testimonial): ?>
                        <tr>
                            <td><?= esc($testimonial['name']) ?></td>
                            <td><?= esc($testimonial['role']) ?></td>
                            <td>
                                <?= esc(strlen($testimonial['message']) > 50 ? substr($testimonial['message'], 0, 50) . '...' : $testimonial['message']) ?>
                            </td>
                            <td>
                                <?php if ($testimonial['image']): ?>
                                <img src="<?= base_url('uploads/testimonials/' . $testimonial['image']) ?>"
                                    alt="<?= esc($testimonial['name']) ?>"
                                    style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%;">
                                <?php else: ?>
                                No Image
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= base_url('edit_testimonial/' . $testimonial['id']) ?>"
                                    class="text-primary me-2" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('delete_testimonial/' . $testimonial['id']) ?>"
                                    onclick="return confirm('Are you sure you want to delete this testimonial?');"
                                    class="text-danger" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center">No testimonials found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>