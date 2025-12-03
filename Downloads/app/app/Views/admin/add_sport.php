<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>


<section id="form-section" class="section-card">
    <div class="card">
        <div class="card-header">
            <h3>Add New Sport</h3>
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

            <form action="<?= base_url('save_sport') ?>" method="post" enctype="multipart/form-data" id="addSportForm">
                <?= csrf_field() ?>

                <div class="row">
                    <!-- Sport Name -->
                    <div class="col-md-6 mb-3">
                        <label for="sport_name" class="form-label fw-semibold">Sport Name</label>
                        <input type="text" name="sport_name" id="sport_name" class="form-control"
                            placeholder="e.g. Football" >
                    </div>

                    <!-- Ground Selection -->
                    <div class="col-md-6 mb-3">
                        <label for="ground" class="form-label fw-semibold">Select Ground</label>
                        <select name="ground" id="ground" class="form-select" >
                            <option value="">-- Select Ground --</option>
                            <option value="Sinhgad Rd">Sinhgad Rd</option>
                            <option value="Gangadham Chowk">Gangadham Chowk</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <!-- Sport Image -->
                    <div class="col-md-12 mb-3">
                        <label for="image" class="form-label fw-semibold">Sport Image</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*" >
                    </div>
                    <!--Allowed Members-->
                    <div class="col-md-12 mb-3">
                        <label for="allowed_member" class="form-label fw-semibold">Allowed Members</label>
                        <input type="number" name="allowed_member" id="allowed_member" class="form-control" min="0" value="0">
                    </div>

                    <!-- Sport Achivements -->
                    <div class="col-md-12 mb-3">
                        <label for="text" class="form-label fw-semibold">Achievements</label>
                        <textarea name="achivements" id="achivements" class="form-control summernote"></textarea>

                    </div>
                    <!-- Sport Achivements -->
                    <div class="col-md-12 mb-3">
                        <label for="complex-info" class="form-label fw-semibold">Complex Information</label>
                        <textarea name="complex_info" id="complex_info" class="form-control summernote"></textarea>

                    </div>
                </div>

                <hr>

                <!-- Batch Details -->
                <h5 class="fw-bold mb-4">Batch Details</h5>

                <div id="batchContainer">

                    <!-- Single Batch Block -->
                    <div class="batch-block border rounded p-3 mb-4">

                        <!-- Batch Name & Age Group -->
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label for="batch_name_0" class="form-label fw-semibold">Batch</label>
                                <input type="text" name="batches[0][name]" id="batch_name_0" class="form-control"
                                    placeholder="e.g. Weekday Three Day Batch" >
                            </div>
                            <div class="col-md-3">
                                <label for="batch_month_0" class="form-label fw-semibold">Month</label>
                                <input type="month" name="batches[0][month]" id="batch_month_0" class="form-control"
                                    >
                            </div>
                            <div class="col-md-3">
                                <label for="age_group_0" class="form-label fw-semibold">Age Group</label>
                                <input type="text" name="batches[0][age_group]" id="age_group_0" class="form-control"
                                    placeholder="e.g. 5 - 15 Years" >
                            </div>
                        </div>

                        <!-- Batch Duration & Price -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="batch_duration_0" class="form-label fw-semibold">Batch Duration</label>
                                <select name="batches[0][duration]" id="batch_duration_0" class="form-select" >
                                    <option value="">-- Select Duration --</option>
                                    <option value="1 Month">1 Month</option>
                                    <option value="3 Months">3 Months</option>
                                    <option value="6 Months">6 Months</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="price_0" class="form-label fw-semibold">Starting Price (₹)</label>
                                <input type="number" name="batches[0][price]" id="price_0" class="form-control"
                                    placeholder="e.g. 2000"  min="0" step="any">
                            </div>
                            <div class="col-md-4">
                                <label for="coach_id" class="form-label fw-semibold">Select Coach</label>
                                <select name="batches[0][coach_id]" id="coach_id_0" class="form-select" >
                                    <option value="">-- Select Coach --</option>
                                    <?php if (!empty($coaches)): ?>
                                    <?php foreach ($coaches as $coach): ?>
                                    <option value="<?= esc($coach['id']) ?>">
                                        <?= esc($coach['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                    <option value="">No coaches available</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                        </div>

                        <!-- Batch Days -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block mb-2">Batch Days</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="batches[0][days][]"
                                        value="Monday" id="batch0-day-monday">
                                    <label class="form-check-label" for="batch0-day-monday">Monday</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="batches[0][days][]"
                                        value="Tuesday" id="batch0-day-tuesday">
                                    <label class="form-check-label" for="batch0-day-tuesday">Tuesday</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="batches[0][days][]"
                                        value="Wednesday" id="batch0-day-wednesday">
                                    <label class="form-check-label" for="batch0-day-wednesday">Wednesday</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="batches[0][days][]"
                                        value="Thursday" id="batch0-day-thursday">
                                    <label class="form-check-label" for="batch0-day-thursday">Thursday</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="batches[0][days][]"
                                        value="Friday" id="batch0-day-friday">
                                    <label class="form-check-label" for="batch0-day-friday">Friday</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="batches[0][days][]"
                                        value="Saturday" id="batch0-day-saturday">
                                    <label class="form-check-label" for="batch0-day-saturday">Saturday</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="batches[0][days][]"
                                        value="Sunday" id="batch0-day-sunday">
                                    <label class="form-check-label" for="batch0-day-sunday">Sunday</label>
                                </div>
                            </div>
                        </div>

                        <!-- Batch Time -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="batch_start_0" class="form-label fw-semibold">Batch Start Time</label>
                                <input type="time" name="batches[0][start_time]" id="batch_start_0" class="form-control"
                                    >
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="batch_end_0" class="form-label fw-semibold">Batch End Time</label>
                                <input type="time" name="batches[0][end_time]" id="batch_end_0" class="form-control"
                                    >
                            </div>
                        </div>

                    </div>

                </div>

                <button type="button" id="addBatchBtn" class="btn btn-outline-primary mb-4">+ Add Another Batch</button>

                <hr>

                <!-- Form Buttons -->
                <div class="form-buttons d-flex gap-2 flex-wrap mt-3">
                    <button type="submit" class="btn btn-success">Save</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                    <button type="button" class="btn btn-outline-dark" onclick="history.back();">Back</button>
                </div>

            </form>

            <script>
            let batchIndex = 1;

            document.getElementById('addBatchBtn').addEventListener('click', () => {
                const container = document.getElementById('batchContainer');
                const firstBatch = container.querySelector('.batch-block');
                const clone = firstBatch.cloneNode(true);

                // Update all input/select names and ids with new batchIndex
                clone.querySelectorAll('input, select').forEach(el => {
                    if (el.name) {
                        el.name = el.name.replace(/\[\d+\]/, `[${batchIndex}]`);
                    }
                    if (el.id) {
                        el.id = el.id.replace(/_\d+/, `_${batchIndex}`);
                    }
                    // Clear values & uncheck checkboxes
                    if (el.type === 'checkbox') {
                        el.checked = false;
                    } else {
                        el.value = '';
                    }
                });

                container.appendChild(clone);
                batchIndex++;
            });
            </script>



        </div>
    </div>
</section>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script>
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
</script>

<?= $this->endSection() ?>