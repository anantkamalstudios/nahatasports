<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3>Mark Attendance</h3>
    <form action="<?= base_url('coach/attendance/save') ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="mb-3">
            <label for="attendance_date" class="form-label">Date</label>
            <input type="date" class="form-control" name="attendance_date" required>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $count=1; foreach($students as $student): ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= esc($student['name']) ?></td>
                    <td>
                        <select name="status[<?= $student['id'] ?>]" class="form-select">
                            <option value="Present">🟢 Present</option>
                            <option value="Absent">🔴 Absent</option>
                            <option value="Holiday">🟡 Holiday</option>
                        </select>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit" class="btn btn-success">Save Attendance</button>
    </form>
</div>

<?= $this->endSection() ?>
