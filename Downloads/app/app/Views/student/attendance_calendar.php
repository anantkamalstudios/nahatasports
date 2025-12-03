<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3 class="mb-3 text-center">Attendance Calendar</h3>

    <!-- Legend -->
    <div class="mb-3 text-center">
        <span class="badge bg-success me-2">Present</span>
        <span class="badge bg-danger me-2">Absent</span>
        <span class="badge bg-warning text-dark">Holiday</span>
    </div>

    <?php
    $year = date('Y');
    $month = date('m');

    // First day of the month
    $firstDayOfMonth = strtotime("$year-$month-01");
    $daysInMonth = date('t', $firstDayOfMonth);
    $startDay = date('N', $firstDayOfMonth); 

    // Weekday names
    $weekDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    ?>

    <table class="table table-bordered text-center calendar-table">
        <thead class="table-light">
            <tr>
                <?php foreach ($weekDays as $day): ?>
                    <th><?= $day ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $day = 1;
            $weekDayCounter = 1;
            echo '<tr>';

            // Empty cells for days before the 1st
            for ($i = 1; $i < $startDay; $i++) {
                echo '<td></td>';
                $weekDayCounter++;
            }

            // Loop through all days of the month
            while ($day <= $daysInMonth) {
                $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
                $status = $attendance[$date] ?? '';
                $colorClass = '';

                if ($status === 'Present') $colorClass = 'bg-success text-white';
                elseif ($status === 'Absent') $colorClass = 'bg-danger text-white';
                elseif ($status === 'Holiday') $colorClass = 'bg-warning';

                echo "<td class='{$colorClass}'><strong>{$day}</strong><br>{$status}</td>";

                $day++;
                $weekDayCounter++;

                // Start new row at the end of the week
                if ($weekDayCounter > 7) {
                    echo '</tr>';
                    if ($day <= $daysInMonth) echo '<tr>';
                    $weekDayCounter = 1;
                }
            }

            // Fill remaining cells of the last week
            if ($weekDayCounter != 1) {
                for ($i = $weekDayCounter; $i <= 7; $i++) {
                    echo '<td></td>';
                }
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<style>
.calendar-table {
    max-width: 900px;
    margin: 0 auto;
    table-layout: fixed;
}

.calendar-table th,
.calendar-table td {
    width: 14.28%; /* 7 days */
    height: 80px;
    vertical-align: top;
    padding: 5px;
    font-size: 0.9rem;
}

.calendar-table td {
    border: 1px solid #dee2e6;
}

.calendar-table td strong {
    display: block;
    margin-bottom: 5px;
}

.badge {
    padding: 6px 12px;
    font-size: 0.9rem;
}
</style>

<?= $this->endSection() ?>
