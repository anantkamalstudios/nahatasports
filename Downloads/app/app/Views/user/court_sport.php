<?= $this->extend('layouts/frontend_main') ?>
<?= $this->section('content') ?>

<style>
    .slot {
        padding: 10px 15px;
        border: 1px solid #ccc;
        margin: 5px;
        cursor: pointer;
        user-select: none;
        transition: all 0.3s ease;
        border-radius: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-width: 120px;
    }
    .slot.selected {
        background-color: #302D77;
        border-color: #302D77;
        color: #fff;
    }
    .slot.disabled-slot {
        pointer-events: none;
        opacity: 0.5;
        cursor: not-allowed;
    }
    .court-btn.active {
        background-color: #302D77;
        color: #fff;
    }
    .court-day {
        font-weight: bold;
        margin-top: 10px;
        color: #302D77;
    }
    .court-day ul {
        padding-left: 20px;
    }
</style>

<section class="py-5">
    <div class="container">
        <h1 class="text-center mb-5 fw-bold" style="color: #302D77;">Nahata Sports Complex</h1>

        <!-- Calendar -->
        <div id="calendar"></div>

        <!-- Courts -->
        <h3 class="mt-5 fw-bold" style="color: #302D77;">Available Courts</h3>
        <div id="courtsContainer" class="d-flex flex-wrap gap-2 my-3"></div>

        <!-- Slots -->
        <h4 class="fw-bold" style="color: #302D77;">Available Slots</h4>
        <div id="slotList" class="d-flex flex-wrap gap-2 my-3"></div>

        <!-- Booking Form -->
        <form method="POST" action="<?= base_url('booking_summary') ?>" id="bookingForm">
            <?= csrf_field() ?>
            <input type="hidden" name="selected_date" id="selectedDateInput">
            <input type="hidden" name="selected_courts" id="selectedCourtsInput">
            <input type="hidden" name="selected_slots" id="selectedSlotsInput">
            <input type="hidden" name="booking_details" id="bookingDetailsInput">

            <div class="d-flex justify-content-between align-items-center mt-4">
                <div id="totalSummary">0 Slot - ₹ 0</div>
                <button type="button" class="btn btn-success" id="proceedBtn">Proceed</button>
            </div>
        </form>
    </div>
</section>

<script>
const ALL_BOOKED_SLOTS = <?= json_encode($bookedSlots) ?>;

document.addEventListener('DOMContentLoaded', () => {
    const calendarEl = document.getElementById('calendar');
    const slotList = document.getElementById('slotList');
    const courtsContainer = document.getElementById('courtsContainer');
    const selectedDateInput = document.getElementById('selectedDateInput');
    const selectedCourtsInput = document.getElementById('selectedCourtsInput');
    const selectedSlotsInput = document.getElementById('selectedSlotsInput');
    const bookingDetailsInput = document.getElementById('bookingDetailsInput');
    const totalSummary = document.getElementById('totalSummary');

    let courtsData = {};
    let selectedSlots = [];
    let bookingDetails = [];
    let selectedCourts = [];
    let selectedCell = null;

    // Initialize Calendar
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: { left: 'prev,next today', center: 'title', right: '' },
        dateClick: (info) => {
            if (selectedCell) selectedCell.classList.remove('selected-date');
            selectedCell = info.dayEl;
            selectedCell.classList.add('selected-date');
            selectedDateInput.value = info.dateStr;
            renderSlots();
        }
    });
    calendar.render();

    // Fetch courts data from API
    fetch('https://nahatasports.com/api/courts_wise_price')
        .then(res => res.json())
        .then(data => {
            courtsData = data.data; 
            renderCourtButtons();
        })
        .catch(err => console.error('Error fetching courts:', err));

    function renderCourtButtons() {
        courtsContainer.innerHTML = '';
        Object.keys(courtsData).forEach(courtName => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.classList.add('court-btn', 'btn', 'btn-outline-primary');
            btn.dataset.courtName = courtName;
            btn.dataset.slots = JSON.stringify(courtsData[courtName]);
            btn.textContent = courtName;
            courtsContainer.appendChild(btn);

            btn.addEventListener('click', () => {
                if (selectedCourts.includes(courtName)) {
                    selectedCourts = selectedCourts.filter(c => c !== courtName);
                    btn.classList.remove('active', 'btn-primary');
                } else {
                    selectedCourts.push(courtName);
                    btn.classList.add('active', 'btn-primary');
                }
                renderSlots();
                updateSelectedInputs();
            });
        });
    }

    function updateSelectedInputs() {
        selectedCourtsInput.value = JSON.stringify(selectedCourts);
        selectedSlotsInput.value = JSON.stringify(selectedSlots);
        bookingDetailsInput.value = JSON.stringify(bookingDetails);
    }

    function updateTotalSummary() {
        let totalPrice = 0;
        selectedSlots.forEach(slotId => {
            const slotEl = document.getElementById(slotId);
            if (slotEl) totalPrice += parseFloat(slotEl.dataset.price);
        });
        totalSummary.textContent = `${selectedSlots.length} Slot${selectedSlots.length !== 1 ? 's' : ''} - ₹ ${totalPrice}`;
    }

    function disableBookedSlots(date) {
        if (!ALL_BOOKED_SLOTS[date]) return;
        Object.keys(ALL_BOOKED_SLOTS[date]).forEach(court => {
            ALL_BOOKED_SLOTS[date][court].forEach(slotId => {
                const slotEl = document.getElementById(slotId);
                if (slotEl) {
                    slotEl.classList.add('disabled-slot');
                    slotEl.querySelector('.plus-icon').textContent = '×';
                }
            });
        });
    }

    function isSlotForSelectedDay(dayKey, selectedDayName) {
        dayKey = dayKey.toLowerCase().trim();
        selectedDayName = selectedDayName.toLowerCase();
        const dayMap = { mon:'monday', tue:'tuesday', wed:'wednesday', thu:'thursday', fri:'friday', sat:'saturday', sun:'sunday' };
        if (dayMap[dayKey]) return dayMap[dayKey] === selectedDayName;
        if (dayKey.includes('–')) {
            const [start, end] = dayKey.split('–').map(d => d.trim());
            const daysOrder = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
            let startIndex = daysOrder.indexOf(dayMap[start.toLowerCase()] || start.toLowerCase());
            let endIndex = daysOrder.indexOf(dayMap[end.toLowerCase()] || end.toLowerCase());
            if (startIndex <= endIndex) return daysOrder.slice(startIndex, endIndex + 1).includes(selectedDayName);
            return daysOrder.slice(startIndex).concat(daysOrder.slice(0, endIndex + 1)).includes(selectedDayName);
        }
        return dayKey === selectedDayName;
    }

    function renderSlots() {
        const date = selectedDateInput.value;
        slotList.innerHTML = '';
        if (!date || selectedCourts.length === 0) {
            slotList.style.display = 'none';
            return;
        }
        const dayNames = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
        const selectedDayName = dayNames[new Date(date).getDay()];
        const normalize = str => str.replace(/\s/g,'_').replace(/[^a-zA-Z0-9_]/g,''); 
    
        let slotHtml = '';
        selectedCourts.forEach(court => {
            const btn = document.querySelector(`.court-btn[data-court-name="${court}"]`);
            const slots = JSON.parse(btn.dataset.slots);
            slotHtml += `<div class="w-100 fw-bold mt-3" style="color:#302D77;">${court}</div>`;
            Object.keys(slots).forEach(category => {
                slotHtml += `<div class="court-day">✅ ${category}<ul>`;
                Object.keys(slots[category]).forEach(dayKey => {
                    if (isSlotForSelectedDay(dayKey, selectedDayName)) {
                        slots[category][dayKey].forEach(slot => {
                            const slotId = `slot_${normalize(court)}_${normalize(category)}_${normalize(dayKey)}_${normalize(slot.time)}`;
                            slotHtml += `<li class="slot" id="${slotId}" data-court="${court}" data-category="${category}" data-day="${dayKey}" data-time="${slot.time}" data-price="${parseFloat(slot.price)}">
                                <span>${slot.time} | ₹${slot.price}</span>
                                <span class="plus-icon">+</span>
                            </li>`;
                        });
                    }
                });
                slotHtml += `</ul></div>`;
            });
        });
        slotList.innerHTML = slotHtml;
        slotList.style.display = 'flex';
        slotList.querySelectorAll('.slot').forEach(slotEl => {
            slotEl.addEventListener('click', () => {
                if (slotEl.classList.contains('disabled-slot')) return;
                const slotId = slotEl.id;
                const detail = {
                    id: slotId,
                    court: slotEl.dataset.court,
                    category: slotEl.dataset.category,
                    day: slotEl.dataset.day,
                    time: slotEl.dataset.time,
                    price: slotEl.dataset.price
                };
                if (selectedSlots.includes(slotId)) {
                    selectedSlots = selectedSlots.filter(id => id !== slotId);
                    bookingDetails = bookingDetails.filter(d => d.id !== slotId);
                    slotEl.classList.remove('selected');
                    slotEl.querySelector('.plus-icon').textContent = '+';
                } else {
                    selectedSlots.push(slotId);
                    bookingDetails.push(detail);
                    slotEl.classList.add('selected');
                    slotEl.querySelector('.plus-icon').textContent = '×';
                }
                updateSelectedInputs();
                updateTotalSummary();
            });
        });
        disableBookedSlots(date);
    }

    document.getElementById('proceedBtn').addEventListener('click', () => {
        const date = selectedDateInput.value;
        const slotsVal = selectedSlotsInput.value;
        if (!date) return Swal.fire('Date Missing', 'Please select a date.', 'warning');
        if (selectedCourts.length === 0) return Swal.fire('Court Missing', 'Please select at least one court.', 'warning');
        if (!slotsVal || JSON.parse(slotsVal).length === 0) return Swal.fire('Slots Missing', 'Please select at least one slot.', 'warning');
        <?php if (session()->get('logged_in')) : ?>
        document.getElementById('bookingForm').submit();
        <?php else : ?>
        Swal.fire({
            icon: 'info',
            title: 'Login Required',
            text: 'Please login to book slots.',
            confirmButtonText: 'Login'
        }).then(() => {
            var loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            loginModal.show();
        });
        <?php endif; ?>
    });
});
</script>

<?= $this->endSection() ?>
