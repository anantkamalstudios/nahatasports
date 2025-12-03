<!DOCTYPE html>
<html>
<head>
    <title>Visitor Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>

<h3>Visitor Pass Report <?= isset($date) ? ' - '.$date : '' ?></h3>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Purpose</th>
            <th>Date on Pass</th>
            <th>Scanned At</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($visitors as $v): ?>
        <tr>
            <td><?= $v['id'] ?></td>
            <td><?= $v['parsed']['name'] ?></td>
            <td><?= $v['parsed']['phone'] ?></td>
            <td><?= $v['parsed']['purpose'] ?></td>
            <td><?= $v['parsed']['date'] ?></td>
            <td><?= $v['scanned_at'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
