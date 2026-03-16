<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
require 'db.php';

$info = "";

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $booking_id = (int)$_POST['booking_id'];
    $status = $_POST['status'];

    if (in_array($status, ['pending','approved','rejected'], true)) {
        $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$status, $booking_id]);
        $info = "Booking status updated to " . htmlspecialchars($status) . ".";
    }
}

// Filter
$filter = $_GET['status'] ?? 'all';
$whereClause = "";
$params = [];
if (in_array($filter, ['pending','approved','rejected'], true)) {
    $whereClause = "WHERE b.status = ?";
    $params[] = $filter;
}

// Fetch all bookings
$sql = "
    SELECT b.*, u.name AS user_name, u.email AS user_email, f.name AS facility_name
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN facilities f ON b.facility_id = f.id
    $whereClause
    ORDER BY b.date DESC, b.start_time DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Community Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="logo">Community<span>Hub</span> Admin</div>
    <nav class="nav">
        <a href="admin_dashboard.php">Bookings</a>
        <span class="nav-user">Admin: <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
        <a href="admin_logout.php" class="nav-auth">Logout</a>
    </nav>
</header>

<section class="section">
    <div class="section-title">
        <h2>Booking Management</h2>
        <p>Approve or reject booking requests submitted by users.</p>
    </div>

    <div class="form-container">
        <?php if ($info): ?>
            <div class="alert alert-success"><?php echo $info; ?></div>
        <?php endif; ?>

        <div class="filter-bar">
            <span>Filter by status:</span>
            <a href="admin_dashboard.php?status=all" class="<?php echo $filter === 'all' ? 'filter-active' : ''; ?>">All</a>
            <a href="admin_dashboard.php?status=pending" class="<?php echo $filter === 'pending' ? 'filter-active' : ''; ?>">Pending</a>
            <a href="admin_dashboard.php?status=approved" class="<?php echo $filter === 'approved' ? 'filter-active' : ''; ?>">Approved</a>
            <a href="admin_dashboard.php?status=rejected" class="<?php echo $filter === 'rejected' ? 'filter-active' : ''; ?>">Rejected</a>
        </div>

        <div class="table-container">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Facility</th>
                        <th>Organizer</th>
                        <th>Contact</th>
                        <th>Attendees</th>
                        <th>Purpose</th>
                        <th>Status</th>
                        <th>Change</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($bookings): ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['date']); ?></td>
                                <td><?php echo htmlspecialchars(substr($booking['start_time'], 0, 5) . " - " . substr($booking['end_time'], 0, 5)); ?></td>
                                <td><?php echo htmlspecialchars($booking['facility_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['user_email']); ?></td>
                                <td><?php echo htmlspecialchars($booking['attendees']); ?></td>
                                <td><?php echo htmlspecialchars($booking['purpose']); ?></td>
                                <td><?php echo htmlspecialchars(ucfirst($booking['status'])); ?></td>
                                <td>
                                    <form method="post" class="inline-form">
                                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                        <select name="status">
                                            <option value="pending" <?php if ($booking['status']==='pending') echo 'selected'; ?>>Pending</option>
                                            <option value="approved" <?php if ($booking['status']==='approved') echo 'selected'; ?>>Approved</option>
                                            <option value="rejected" <?php if ($booking['status']==='rejected') echo 'selected'; ?>>Rejected</option>
                                        </select>
                                        <button type="submit" class="btn-small">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9">No bookings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<footer class="footer">
    <p>© 2025 CommunityHub – Admin Panel</p>
</footer>
</body>
</html>
