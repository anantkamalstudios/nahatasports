<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Multi-Centers List</h3>
            <a href="<?= base_url('add_multicenter') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Multi-Center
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
                            <th scope="col">Address</th>
                            <th scope="col">Map URL</th>
                            <th scope="col">Sports Offered</th>
                            <th scope="col">Images</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($multicenters)) : ?>
                        <?php foreach ($multicenters as $center) : ?>
                        <tr>
                            <td><?= esc($center['id']) ?></td>
                            <td><?= esc($center['name']) ?></td>
                            <td><?= esc($center['address']) ?></td>
                            <td>
                                <a href="<?= esc($center['map_url']) ?>" target="_blank">
                                    <?= esc(strlen($center['map_url']) > 50 ? substr($center['map_url'], 0, 50) . '...' : $center['map_url']) ?>
                                </a>
                            </td>
                            <td>
                                <?php 
                                            $sports = json_decode($center['sports']);
                                            if ($sports) {
                                                echo implode(', ', $sports);
                                            } else {
                                                echo '-';
                                            }
                                        ?>
                            </td>
                            <td>
                                <?php
                                            $images = json_decode($center['images']);
                                            if ($images) {
                                                foreach ($images as $img) {
                                                    ?>
                                <img src="<?= base_url($img) ?>" alt="Multi-Center Image"
                                    style="width: 80px; margin-right: 5px;">
                                <?php
                                                }
                                            } else {
                                                echo 'No images';
                                            }
                                        ?>
                            </td>
                            <td>
                                <a href="<?= base_url('edit_multicenter/' . $center['id']) ?>"
                                    class="text-primary me-2">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('delete_multicenter/' . $center['id']) ?>"
                                    onclick="return confirm('Are you sure you want to delete this center?');"
                                    class="text-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center">No multi-centers found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>