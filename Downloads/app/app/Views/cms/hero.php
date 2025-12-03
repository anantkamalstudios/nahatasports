<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Slides List</h3>
            <a class="btn btn-primary" href="<?= base_url('add_hero') ?>">Add Hero</a>
        </div>

        <div class="card-body">

            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Title</th>
                            <th scope="col">Description</th>
                            <th scope="col">Image</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($slides)) : ?>
                        <?php foreach ($slides as $slide) : ?>
                        <tr>
                            <td><?= esc($slide['id']) ?></td>
                            <td><?= esc($slide['title']) ?></td>
                            <td>
                                <?= esc(strlen($slide['description']) > 50 ? substr($slide['description'], 0, 50) . '...' : $slide['description']) ?>
                            </td>
                            <td>
                                <img src="<?= base_url($slide['image']) ?>" alt="Slide Image" style="width: 100px;">
                            </td>
                            <td>
                                <a href="<?= base_url('edit_hero/' . $slide['id']) ?>" class="text-primary me-2">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('delete_hero/' . $slide['id']) ?>"
                                    onclick="return confirm('Are you sure you want to delete this slide?');"
                                    class="text-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center">No slides found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>