<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section id="table-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Coaches</h3>
            <a class="btn btn-primary" href="<?= base_url('add_coach') ?>">Add Coach</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Sport</th>
                            <th>Ground</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($coaches) && is_array($coaches)) : ?>
                            <?php $i = 1; foreach ($coaches as $coach) : ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= esc($coach['name']) ?></td>
                                    <td><?= esc($coach['sport']) ?></td>
                                    <td><?= esc($coach['ground']) ?></td>
                                    <td>
                                        <a href="<?= base_url('edit_coach/' . $coach['id']) ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="<?= base_url('delete_coach/' . $coach['id']) ?>"
                                           onclick="return confirm('Are you sure?')"
                                           class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="text-center">No coaches found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
