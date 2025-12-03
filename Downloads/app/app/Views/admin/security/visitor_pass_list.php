<?= $this->extend('layouts/main'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <h3 class="mb-3"><i class="fas fa-shield-alt"></i> Visitor Pass List</h3>
        <form method="POST" class="row mb-2">
            <?= csrf_field() ?>
            <div class="col-md-3">
                <input type="date" name="date" class="form-control" value="<?= $date ?? '' ?>">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary">Filter</button>
                <a href="<?= base_url('visitor_pass_list') ?>" class="btn btn-secondary">Reset</a>
            </div>
        </form>
        
        <div class="row mb-2">
            <div class="col-md-12 text-end">
                <a href="<?= base_url('visitor_pass_export_excel?date=' . $date) ?>"
                   class="btn btn-success">
                    Export Excel
                </a>
            </div>
        </div>


    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Sr.No</th>
                <th>Visitor Details</th>
                <th>Scanned At</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($visitors)): ?>
                <?php 
                $i = 1;
                foreach ($visitors as $v): ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td>
                            <strong>Name:</strong> <?= $v['parsed']['name']; ?><br>
                            <strong>Phone:</strong> <?= $v['parsed']['phone']; ?><br>
                            <strong>Purpose:</strong> <?= $v['parsed']['purpose']; ?><br>
                            <strong>Date:</strong> <?= $v['parsed']['date']; ?>
                        </td>
                        <td><?= $v['scanned_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center">No Visitor Passes Found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection(); ?>
