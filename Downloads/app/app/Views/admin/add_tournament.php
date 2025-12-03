<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="my-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="mb-0">Add Event</h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('save_tournament') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="image" class="form-label">Image <span class="text-danger">*</span></label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">Pass Description <span class="text-danger">*</span></label>
                    <textarea name="content" id="content" class="form-control summernote"></textarea>
                </div>

                <!--<div class="mb-3">-->
                <!--    <label for="allowed_members" class="form-label">Allowed Members <span class="text-danger">*</span></label>-->
                <!--    <input type="number" name="allowed_members" id="allowed_members" class="form-control" min="1" required>-->
                <!--</div>-->
                
                  <!-- New Tournament Date Field -->
                <!--<div class="mb-3">-->
                <!--    <label for="tournament_date" class="form-label">Tournament Date <span class="text-danger">*</span></label>-->
                <!--    <input type="date" name="tournament_date" id="tournament_date" class="form-control" required>-->
                <!--</div>-->
                <!--<div class="mb-3">-->
                <!--    <label for="price" class="form-label">Price <span class="text-danger">*</span></label>-->
                <!--    <input type="number" name="price" id="price" class="form-control" required>-->
                <!--</div>-->
                
                <!--<div class="mb-3">-->
                <!--    <label for="valid_till" class="form-label">Valid Till <span class="text-danger">*</span></label>-->
                <!--    <input type="datetime-local" name="valid_till" id="valid_till" class="form-control" required>-->
                <!--</div>-->

                <!-- Slots Section -->
                <div class="mb-3">
                    <label class="form-label">Event Slots & Time</label>
                    <table class="table table-bordered" id="slotsTable">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Date</th>
                                <th>Price</th>
                                <th>Pass Type</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th><button type="button" class="btn btn-sm btn-primary" id="addSlot">+</button></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="slots[0][name]" class="form-control" required></td>
                                <td><input type="date" name="slots[0][pass_date]" class="form-control" required></td>
                                <td><input type="number" name="slots[0][pass_price]" class="form-control" required></td>
                                <td><input type="text" name="slots[0][pass_type]" class="form-control" required></td>
                                <td><input type="time" name="slots[0][start_time]" class="form-control" required></td>
                                <td><input type="time" name="slots[0][end_time]" class="form-control" required></td>
                                <td><button type="button" class="btn btn-sm btn-danger removeSlot">X</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-success">Save</button>
                <a href="<?= base_url('tournament') ?>" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</section>


<!-- Summernote initialization -->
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

    let slotIndex = 1;
    $('#addSlot').click(function() {
        $('#slotsTable tbody').append(`
            <tr>
                <td><input type="text" name="slots[${slotIndex}][name]" class="form-control" required></td>
                <td><input type="date" name="slots[${slotIndex}][pass_date]" class="form-control" required></td>
                <td><input type="number" name="slots[${slotIndex}][pass_price]" class="form-control" required></td>
                <td><input type="text" name="slots[${slotIndex}][pass_type]" class="form-control" required></td>
                <td><input type="time" name="slots[${slotIndex}][start_time]" class="form-control" required></td>
                <td><input type="time" name="slots[${slotIndex}][end_time]" class="form-control" required></td>
                <td><button type="button" class="btn btn-sm btn-danger removeSlot">X</button></td>
            </tr>
        `);
        slotIndex++;
    });

    $(document).on('click', '.removeSlot', function() {
        $(this).closest('tr').remove();
    });
});
</script>

<?= $this->endSection() ?>
