<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header">
            <h3>Edit Sport</h3>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('update_sport/' . $sport['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <!-- Sport Details -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sport Name</label>
                        <input type="text" name="sport_name" class="form-control" value="<?= esc($sport['sport_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Select Ground</label>
                        <select name="ground" class="form-select" required>
                            <option value="">-- Select Ground --</option>
                            <option value="Sinhgad Rd" <?= $sport['ground'] == 'Sinhgad Rd' ? 'selected' : '' ?>>Sinhgad Rd</option>
                            <option value="Gangadham Chowk" <?= $sport['ground'] == 'Gangadham Chowk' ? 'selected' : '' ?>>Gangadham Chowk</option>
                        </select>
                    </div>
                </div>

                <!-- Sport Image -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sport Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if (!empty($sport['image'])): ?>
                    <div class="mt-2">
                        <img src="<?= base_url('public/uploads/sports/' . $sport['image']) ?>" height="100" alt="Sport Image">
                        <small class="text-muted d-block">Current image</small>
                    </div>
                    <?php endif; ?>
                </div>
                 <!-- allowed_member -->
                    <div class="col-md-12 mb-3">
                        <label for="allowed_member" class="form-label fw-semibold">Allowed Members</label>
                        <input type="number" name="allowed_member" id="allowed_member" class="form-control" value="<?= esc($sport['allowed_member'] ?? '0') ?>">
                    </div>

                <!-- Achievements & Complex Info -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Achievements</label>
                    <textarea name="achivements" class="form-control summernote"><?= esc($sport['achivements']) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Complex Information</label>
                    <textarea name="complex_info" class="form-control summernote"><?= esc($sport['complex_info']) ?></textarea>
                </div>

                <hr>

                <!-- Batch Details -->
                <h5 class="fw-bold mb-3">Batch Details</h5>
                <div id="batchContainer">
                    <?php if (!empty($batches)) : ?>
                        <?php foreach ($batches as $index => $batch) : ?>
                            <div class="batch-block border rounded p-3 mb-4">
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Batch Name</label>
                                        <input type="text" name="batches[<?= $index ?>][name]" class="form-control" value="<?= esc($batch['name']) ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Batch Month</label>
                                        <input type="month" name="batches[<?= $index ?>][month]" class="form-control" value="<?= esc($batch['month']) ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Age Group</label>
                                        <input type="text" name="batches[<?= $index ?>][age_group]" class="form-control" value="<?= esc($batch['age_group']) ?>">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Batch Duration</label>
                                        <select name="batches[<?= $index ?>][duration]" class="form-select">
                                            <option value="">-- Select Duration --</option>
                                            <option value="1 Month" <?= $batch['duration'] == '1 Month' ? 'selected' : '' ?>>1 Month</option>
                                            <option value="3 Months" <?= $batch['duration'] == '3 Months' ? 'selected' : '' ?>>3 Months</option>
                                            <option value="6 Months" <?= $batch['duration'] == '6 Months' ? 'selected' : '' ?>>6 Months</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Starting Price (₹)</label>
                                        <input type="number" name="batches[<?= $index ?>][price]" class="form-control" value="<?= esc($batch['price']) ?>" min="0" step="any">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Select Coach</label>
                                        <select name="batches[<?= $index ?>][coach_id]" class="form-select">
                                            <option value="">-- Select Coach --</option>
                                            <?php foreach ($coaches as $coach): ?>
                                                <option value="<?= esc($coach['id']) ?>" <?= ($batch['coach_id'] == $coach['id']) ? 'selected' : '' ?>><?= esc($coach['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold d-block mb-2">Batch Days</label>
                                    <?php
                                    $batchDays = explode(',', $batch['days'] ?? '');
                                    foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day):
                                    ?>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="batches[<?= $index ?>][days][]" value="<?= $day ?>" <?= in_array($day, $batchDays) ? 'checked' : '' ?>>
                                            <label class="form-check-label"><?= $day ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Batch Start Time</label>
                                        <input type="time" name="batches[<?= $index ?>][start_time]" class="form-control" value="<?= esc($batch['start_time']) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Batch End Time</label>
                                        <input type="time" name="batches[<?= $index ?>][end_time]" class="form-control" value="<?= esc($batch['end_time']) ?>">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <button type="button" id="addBatchBtn" class="btn btn-outline-primary mb-3">+ Add Another Batch</button>

                <!-- Form Buttons -->
                <div class="d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                    <button type="button" class="btn btn-outline-dark" onclick="history.back();">Back</button>
                </div>
            </form>
        </div>
    </div>
</section>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>

<script>
let batchIndex = <?= !empty($batches) ? count($batches) : 0 ?>;

// Initialize existing Summernote editors
$(document).ready(function() {
    $('.summernote').summernote({
        height: 200,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['codeview', 'help']]
        ]
    });
});

// Add new batch dynamically
document.getElementById('addBatchBtn').addEventListener('click', function() {
    const container = document.getElementById('batchContainer');
    const template = `
        <div class="batch-block border rounded p-3 mb-4">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Batch Name</label>
                    <input type="text" name="batches[\${batchIndex}][name]" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Batch Month</label>
                    <input type="month" name="batches[\${batchIndex}][month]" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Age Group</label>
                    <input type="text" name="batches[\${batchIndex}][age_group]" class="form-control">
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Batch Duration</label>
                    <select name="batches[\${batchIndex}][duration]" class="form-select">
                        <option value="">-- Select Duration --</option>
                        <option value="1 Month">1 Month</option>
                        <option value="3 Months">3 Months</option>
                        <option value="6 Months">6 Months</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Starting Price (₹)</label>
                    <input type="number" name="batches[\${batchIndex}][price]" class="form-control" min="0" step="any">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Select Coach</label>
                    <select name="batches[\${batchIndex}][coach_id]" class="form-select">
                        <option value="">-- Select Coach --</option>
                        <?php foreach ($coaches as $coach): ?>
                        <option value="<?= esc($coach['id']) ?>"><?= esc($coach['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold d-block mb-2">Batch Days</label>
                <?php foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="batches[\${batchIndex}][days][]" value="<?= $day ?>">
                    <label class="form-check-label"><?= $day ?></label>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Batch Start Time</label>
                    <input type="time" name="batches[\${batchIndex}][start_time]" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Batch End Time</label>
                    <input type="time" name="batches[\${batchIndex}][end_time]" class="form-control">
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', template);
    batchIndex++;
});
</script>

<?= $this->endSection() ?>
