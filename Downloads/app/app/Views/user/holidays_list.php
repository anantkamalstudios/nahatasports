<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<style>
.table-header-custom th {
    background-color: #302D77;
    color: white;
    font-weight: bold;
}
</style>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77;">Holidays</h1>

        <?php if (!empty($holidays) && is_array($holidays)) : ?>
        <div class="card shadow-sm border-0">
            <div class="card-body text-start">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="table-header-custom">
                            <tr>
                                <th style="width: 20%;">Date</th>
                                <th style="width: 30%;">Purpose</th>
                                <th style="width: 50%;">Cover Up</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($holidays as $item) : ?>
                            <tr>
                                <td><?= esc($item['date']) ?></td>
                                <td><?= esc($item['purpose']) ?></td>
                                <td><?= $item['coverup'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php else : ?>
        <p class="text-center">No holidays found.</p>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>