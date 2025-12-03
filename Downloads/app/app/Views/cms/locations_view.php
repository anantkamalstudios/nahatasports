<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<style>
    /* Table Styles */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    table th, table td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }

    table th {
        background-color: #f8f9fa;
        color: #343a40;
    }

    /* Button Styles */
    button {
        padding: 8px 16px;
        margin: 5px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        font-size: 14px;
        border-radius: 5px;
    }

    button:hover {
        background-color: #e9ecef;
    }

    button i {
        margin-right: 5px;
    }

    /* Icon Button Styles */
    .btn-toggle {
        background-color: #007bff;
        color: white;
    }

    .btn-toggle:hover {
        background-color: #0056b3;
    }

    .btn-edit {
        background-color: #ffc107;
        color: white;
    }

    .btn-edit:hover {
        background-color: #e0a800;
    }

    .btn-delete {
        background-color: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background-color: #c82333;
    }

    /* Form Styles */
    .form-group label {
        font-weight: bold;
    }

    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    button[type="submit"] {
        padding: 10px 20px;
        background-color: #28a745;
        color: white;
        border: none;
        cursor: pointer;
        border-radius: 5px;
    }

    button[type="submit"]:hover {
        background-color: #218838;
    }
</style>

<section id="form-section" class="section-card">
    <h1>Locations</h1>
    
    <!-- Table to display locations -->
    <table id="location-table" class="table">
        <thead>
            <tr>
                <th>Location Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($locations as $location): ?>
                <tr id="location-<?= $location['id'] ?>">
                    <td><?= $location['name'] ?></td>
                    <td><?= ucfirst($location['status']) ?></td>
                    <td>
                        <button class="btn-toggle" onclick="toggleLocationStatus(<?= $location['id'] ?>)">
                            <i class="fas fa-toggle-on"></i>
                            <?= $location['status'] === 'active' ? 'Disable' : 'Enable' ?>
                        </button>
                        <button class="btn-edit" onclick="editLocation(<?= $location['id'] ?>)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn-delete" onclick="deleteLocation(<?= $location['id'] ?>)">
                            <i class="fas fa-trash-alt"></i> Delete
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Form to add new location -->
    <h2>Add Location</h2>
    <form id="add-location-form" action="<?= site_url('add-location') ?>" method="POST">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="location-name">Location Name:</label>
            <input type="text" id="location-name" name="name" required>
        </div>
        <button type="submit">Add Location</button>
    </form>

    <!-- Form to edit location (hidden by default) -->
    <h2>Edit Location</h2>
    <form id="edit-location-form" action="<?= site_url('edit-location') ?>" method="POST" style="display: none;">
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="edit-location-name">Location Name:</label>
            <input type="text" id="edit-location-name" name="name" required>
            <input type="hidden" id="edit-location-id" name="id">
        </div>
        <button type="submit">Update Location</button>
    </form>
</section>

<script>
    // Toggle location status
    function toggleLocationStatus(locationId) {
        const url = '/toggle-location/' + locationId;

        fetch(url, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const locationItem = document.getElementById('location-' + locationId);
                const button = locationItem.querySelector('.btn-toggle');
                const status = data.status === 'active' ? 'Disable' : 'Enable';
                button.innerHTML = `<i class="fas fa-toggle-on"></i> ${status}`;
                locationItem.querySelector('td:nth-child(2)').textContent = data.status.charAt(0).toUpperCase() + data.status.slice(1);
            } else {
                alert('Error toggling location status!');
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Show edit form with the location details
    function editLocation(locationId) {
        const locationItem = document.getElementById('location-' + locationId);
        const locationName = locationItem.querySelector('td:nth-child(1)').textContent;

        // Populate the form with current location data
        document.getElementById('edit-location-id').value = locationId;
        document.getElementById('edit-location-name').value = locationName;

        // Show the edit form
        document.getElementById('edit-location-form').style.display = 'block';
        window.scrollTo(0, document.getElementById('edit-location-form').offsetTop);
    }

    // Delete location
    function deleteLocation(locationId) {
        const confirmed = confirm('Are you sure you want to delete this location?');

        if (confirmed) {
            const url = '/delete-location/' + locationId;

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'  // CSRF protection
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const locationItem = document.getElementById('location-' + locationId);
                    locationItem.remove();  // Remove the row from the table
                } else {
                    alert('Error deleting location!');
                }
            })
            .catch(error => console.error('Error:', error));
        }
    }
</script>

<?= $this->endSection() ?>
