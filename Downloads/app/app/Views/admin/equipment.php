<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="equipment-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3>Equipment List</h3>
            <a href="<?= base_url('add_equipment') ?>" class="btn btn-black">Add New</a>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($equipment)): ?>
                    <?php foreach ($equipment as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <?php if (!empty($item['image'])): ?>
                            <img src="<?= base_url(esc($item['image'])) ?>" alt="<?= esc($item['name']) ?>" width="80">
                            <?php else: ?>
                            No image
                            <?php endif; ?>

                        </td>
                        <td><?= esc($item['name']) ?></td>
                        <td><?= number_format($item['price'], 2) ?></td>
                        <td>
                            <a href="<?= base_url('edit_equipment/' . $item['id']) ?>"
                                class="btn btn-sm btn-primary">Edit</a>
                            <a href="<?= base_url('delete_equipment/' . $item['id']) ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="5">No equipment found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection() ?>