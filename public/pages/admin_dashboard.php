<?php
require_once __DIR__ . '/../../src/db_connection.php';

// Check if admin is logged in
if (!isset($_SESSION["admin_id"])) {
    header('Location: admin_login.html');
    exit;
}

// Fetch all appointments
$query = "SELECT * FROM appointment ORDER BY app_date DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="../assets/css/common.css">
    <script src="../assets/js/app.js" defer></script>
    <script src="../assets/js/admin.js" defer></script>
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
        <button type="button" onclick="logoutAdmin()">Logout</button>
    </header>

    <section class="appointments-container">
        <h2>Manage Appointments</h2>
        <table>
            <tr>
                <th>Name</th>
                <th>Guardian</th>
                <th>Date</th>
                <th>Time</th>
                <th>Contact</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><?= htmlspecialchars($row['guardian']) ?></td>
                    <td><?= htmlspecialchars($row['app_date']) ?></td>
                    <td><?= htmlspecialchars($row['time']) ?></td>
                    <td><?= htmlspecialchars($row['contacts']) ?></td>
                    <td id="status-<?= $row['id'] ?>"><?= htmlspecialchars($row['status'] ?? 'Pending') ?></td>
                    <td>
                        <button class="confirm-btn" onclick="confirmAppointment(<?= $row['id'] ?>)">Confirm</button>
                        <button class="delete-btn" onclick="cancelAppointment(<?= $row['id'] ?>)">Cancel</button>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </section>

</body>
</html>
