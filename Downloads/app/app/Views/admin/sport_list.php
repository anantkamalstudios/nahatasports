<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Sports List</h3>
        </div>
        <div class="card-body">

            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
            <?php endif; ?>

            <table class="table table-striped table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Sport Name</th>
                        <th>Ground</th>
                        <th>Status</th>
                        <th>Action</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($sports)): ?>
                        <?php foreach ($sports as $index => $sport): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= esc($sport['sport_name']) ?></td>
                            <td><?= esc($sport['ground']) ?></td>
                            <td> status</td>
                             <td>
                            <a href="<?= base_url('sport-coaches/' . $sport['id']) ?>" class="btn btn-primary btn-sm">
                                View Coaches
                            </a>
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
</section>

<?= $this->endSection() ?>
