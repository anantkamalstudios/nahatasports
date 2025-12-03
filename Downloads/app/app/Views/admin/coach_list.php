<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>





<section id="table-section" class="section-card">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Sports List</h3>
            <?php if (session()->get('role') === 'admin'): ?>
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
                            <th>Availability</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($coaches)): ?>
                        <?php $sr = 1; ?>
                        <?php foreach ($coaches as $coach): ?>
                        <tr>
                            <td><?= $sr++; ?></td>
                            <td><?= esc($coach['name']) ?></td>
                            <td><?= esc($sport['ground']) ?></td>
                            <td>
                                <?php  $days = explode(',', $coach['availability']);  ?>
                                <p class="mb-1" style="font-size: 15px;">
                                    <?php foreach ($days as $day): ?>
                                    <span class="badge bg-success rounded-pill me-1 mb-1"><?= trim(esc($day)) ?></span>
                                    <?php endforeach; ?>
                                </p>
                            </td>

                            <td>
                                <?php if (session()->get('role') === 'admin'): ?>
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
                                <a href="#" class="btn btn-sm btn-info">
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