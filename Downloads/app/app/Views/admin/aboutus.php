<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="aboutus-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">About Us</h3>
            <a href="<?= base_url('add_aboutus') ?>" class="btn btn-black">Add New</a>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Sinhagad Center</th>
                        <th>Gangadham Center</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($aboutus)): ?>
                    <?php foreach ($aboutus as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= esc($item['title']) ?></td>

                        <!-- Sinhagad Center -->
                        <td>
                            <?php if (!empty($item['sinhagad_image'])): ?>
                            <img src="<?= base_url('uploads/aboutus/' . $item['sinhagad_image']) ?>"
                                alt="Sinhagad Image"
                                style="max-width: 100px; height: auto; display: block; margin-bottom: 5px;">
                            <?php endif; ?>
                            <div style="max-height: 100px; overflow: auto;">
                                <?= $item['sinhagad_description'] ?>
                            </div>
                        </td>

                        <!-- Gangadham Center -->
                        <td>
                            <?php if (!empty($item['gangadham_image'])): ?>
                            <img src="<?= base_url('uploads/aboutus/' . $item['gangadham_image']) ?>"
                                alt="Gangadham Image"
                                style="max-width: 100px; height: auto; display: block; margin-bottom: 5px;">
                            <?php endif; ?>
                            <div style="max-height: 100px; overflow: auto;">
                                <?=  $item['gangadham_description'] ?>
                            </div>
                        </td>

                        <td>
                            <a href="<?= base_url('edit_aboutus/' . $item['id']) ?>"
                                class="btn btn-sm btn-primary">Edit</a>
                            <a href="<?= base_url('delete_aboutus/' . $item['id']) ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="5">No About Us content found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?= $this->endSection() ?>