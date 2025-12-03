<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">FAQs</h3>
            <a href="<?= base_url('add_faq') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add FAQ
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
                            <th>Title</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($faqs)): ?>
                        <?php foreach ($faqs as $faq): ?>
                        <tr>
                            <td><?= esc($faq['question']) ?></td>
                            <td>
                                <?= esc(strlen($faq['answer']) > 50 ? substr($faq['answer'], 0, 50) . '...' : $faq['answer']) ?>
                            </td>
                            <td>
                                <a href="<?= base_url('/edit_faq/'.$faq['id']) ?>" class="text-primary me-2"
                                    title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('/delete_faq/'.$faq['id']) ?>"
                                    onclick="return confirm('Are you sure to delete this FAQ?')" class="text-danger"
                                    title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">No FAQs found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>