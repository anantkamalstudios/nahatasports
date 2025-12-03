<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="table-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Sports List</h3>
            <?php if (session()->get('role') === 'superAdmin' || session()->get('role') === 'admin'): ?>
                <a class="btn btn-primary" href="<?= base_url('add_sport') ?>">Add Sport</a>
            <?php endif; ?>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Sr</th>
                            <th>Sport Name</th>
                            <th>Ground</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($sports) && is_array($sports)): ?>
                        <?php $sr = 1; ?>
                        <?php foreach ($sports as $sport): ?>
                        <tr>
                            <td><?= $sr++; ?></td>
                            <td><?= esc($sport['sport_name']) ?></td>
                            <td><?= esc($sport['ground']) ?></td>
                            <td>
                                <?php if (session()->get('role') === 'superAdmin' || session()->get('role') === 'admin'): ?>
                                <a href="<?= base_url('edit_sport/' . $sport['id']) ?>"
                                    class="btn btn-sm btn-warning me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('delete_sport/' . $sport['id']) ?>"
                                    onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger me-1">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                                <?php endif; ?>

                                <?php if (session()->get('role') === 'user'): ?>
                                <a href="<?= base_url('coach_list/' . $sport['id']) ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">No sports found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>


<?= $this->endSection() ?>