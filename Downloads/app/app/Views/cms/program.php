<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Coaching Programs List</h3>
            <a href="<?= base_url('add_program') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Program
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
                            <th scope="col">Title</th>
                            <th scope="col">Image</th>
                            <th scope="col">Location</th>
                            <th scope="col">Age Group</th>
                            <th scope="col">Timings</th>
                            <th scope="col">Booking URL</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($programs)) : ?>
                        <?php foreach ($programs as $program) : ?>
                        <tr>
                            <td><?= esc($program['id']) ?></td>
                            <td><?= esc($program['title']) ?></td>
                            <td>
                                <img src="<?= base_url($program['image']) ?>" alt="Program Image" style="width: 100px;">
                            </td>
                            <td><?= esc($program['location']) ?></td>
                            <td><?= esc($program['age_group']) ?></td>
                            <td><?= esc($program['timings']) ?></td>
                            <td>
                                <a href="<?= esc($program['booking_url']) ?>" target="_blank">
                                    <?= esc($program['booking_url']) ?>
                                </a>
                            </td>
                            <td>
                                <a href="<?= base_url('edit_program/' . $program['id']) ?>" class="text-primary me-2">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('delete_program/' . $program['id']) ?>"
                                    onclick="return confirm('Are you sure you want to delete this program?');"
                                    class="text-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else : ?>
                        <tr>
                            <td colspan="8" class="text-center">No coaching programs found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>