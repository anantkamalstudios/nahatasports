<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Sports List</h3>
        </div>
        <div class="card-body">
            <?php if (!empty($coaches)): ?>
            <table class="table table-striped table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Sport</th>
                        <th>Price</th>
                        <th>Availability</th>
                        <th>Ground</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($coaches as $index => $coach): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= esc($coach['name']) ?></td>
                        <td><?= esc($coach['sport']) ?></td>
                        <td><?= esc($coach['price']) ?></td>
                        <td><?= esc($coach['availability']) ?></td>

                        <td><?= esc($coach['awards']) ?></td>
                        <td>
                            <a href="<?= base_url('enroll_course/' . $coach['id']) ?>" class="btn btn-primary btn-sm">
                                Enroll Now
                            </a>

                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p>No coaches found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>