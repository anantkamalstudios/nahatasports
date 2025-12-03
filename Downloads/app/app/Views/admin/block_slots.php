<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3 class="mb-3"><i class="fas fa-ban"></i> Block Court Slots</h3>

    <form class="card p-3 shadow-sm mb-4">
        <div class="row">
            <div class="col-md-3">
                <label><b>Select Date</b></label>
                <input type="date" id="selected_date" class="form-control">
            </div>

            <div class="col-md-4">
                <label><b>Select Court</b></label>
                <select id="court_name" class="form-control">
                    <option value="">Select Court</option>
                    <option>Badminton Court 1</option>
                    <option>Badminton Court 2</option>
                    <option>Badminton Court 3</option>
                    <option>Badminton Court 4</option>
                    <option>Pickle Ball (Indoor)</option>
                    <option>BasketBall Court</option>
                    <option>Cricket Nets</option>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button type="button" onclick="loadSlots()" class="btn btn-dark w-100">Fetch Slots</button>
            </div>
        </div>
    </form>

    <div id="slotContainer"></div>
</div>

<script>
function loadSlots() {

    let date  = document.getElementById("selected_date").value;
    let court = document.getElementById("court_name").value;

    if (!date || !court) {
        alert("Select date and court");
        return;
    }

    document.getElementById("slotContainer").innerHTML = "Loading...";

    fetch(`/api/fetchslots?date=${date}&court=${court}`)
        .then(res => res.json())
        .then(data => {

            const monthKey = date.substring(0, 7);
            const slots = data.data[monthKey][date][court];

            renderSlots(slots, court, date);
        });
}

function renderSlots(slots, court, date) {
    let html = `
    <div class="card p-3 shadow-sm">
        <h5>Slots for ${court} on ${date}</h5>
        <table class="table table-bordered mt-3">
            <thead><tr>
                <th>Time</th>
                <th>Price</th>
                <th>Type</th>
                <th>Status</th>
                <th>Action</th>
            </tr></thead><tbody>
    `;

    slots.forEach(slot => {

        let badge = slot.booked ?
            '<span class="badge bg-danger">Booked</span>' :
            (slot.blocked ?
                '<span class="badge bg-warning text-dark">Blocked</span>' :
                '<span class="badge bg-success">Available</span>');

        let btn = "";

        if (!slot.booked && !slot.blocked) {
            btn = `<button class='btn btn-danger btn-sm' onclick="blockSlot('${court}','${date}','${slot.time}')">Block</button>`;
        }

        if (slot.blocked) {
            btn = `<button class='btn btn-primary btn-sm' onclick="unblockSlot('${court}','${date}','${slot.time}')">Unblock</button>`;
        }

        html += `
            <tr>
                <td>${slot.time}</td>
                <td>${slot.price}</td>
                <td>${slot.type}</td>
                <td>${badge}</td>
                <td>${btn}</td>
            </tr>
        `;
    });

    html += "</tbody></table></div>";

    document.getElementById("slotContainer").innerHTML = html;
}


function blockSlot(court, date, time) {
    fetch("/admin/api/block-slot", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({court_name: court, date: date, slot_time: time})
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message);
        loadSlots();
    });
}

function unblockSlot(court, date, time) {
    fetch("/admin/api/unblock-slot", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({court_name: court, date: date, slot_time: time})
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message);
        loadSlots();
    });
}
</script>

<?= $this->endSection() ?>
