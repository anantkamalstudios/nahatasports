<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header">
            <h3>Submit Feedback for <?= esc($student['name']) ?></h3>
        </div>
        <div class="card-body">
            <form method="post" action="<?= base_url('feedback/' . $student['id']) ?>">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="feedback" class="form-label">Write your feedback:</label>
                        <textarea name="feedback" id="feedback" class="form-control" rows="5"
                            placeholder="Enter feedback here..." required></textarea>
                    </div>
                </div>
                <div class="form-buttons">
                    <button type="submit" class="btn btn-success">Submit Feedback</button>
                    <button type="button" class="btn btn-outline-dark"
                        onclick="window.location.href='<?= base_url('students') ?>'">Back</button>
                </div>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>