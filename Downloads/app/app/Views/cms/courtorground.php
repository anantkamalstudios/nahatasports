<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Courts & Grounds List</h3>
            <a href="<?= base_url('add_courtorground') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Court/Ground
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
                            <th scope="col">ID</th>
                            <th scope="col">Name</th>
                            <th scope="col">Description</th>
                            <th scope="col">Image</th>
                            <th scope="col">Booking URL</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($courts)) : ?>
                        <?php foreach ($courts as $court) : ?>
                        <tr>
                            <td><?= esc($court['id']) ?></td>
                            <td><?= esc($court['name']) ?></td>
                            <td><?= nl2br(esc($court['description'])) ?></td>
                            <td>
                                <img src="<?= base_url($court['image']) ?>" alt="Court Image" style="width: 100px;">
                            </td>
                            <td><?= esc($court['booking_url']) ?></td>
                            <td>
                                <a href="<?= base_url('edit_courtorground/' . $court['id']) ?>"
                                    class="text-primary me-2">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('delete_courtorground/' . $court['id']) ?>"
                                    onclick="return confirm('Are you sure you want to delete this court/ground?');"
                                    class="text-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center">No court/ground data found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>