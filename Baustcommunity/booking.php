<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

$message = "";

// Ensure session user still exists (prevents FK errors if user row was removed)
$stmt = $pdo->prepare("SELECT id, name FROM users WHERE id = ? AND is_admin = 0 LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$currentUser) {
    session_unset();
    session_destroy();
    header("Location: login.php?expired=1");
    exit;
}
if (!isset($_SESSION['user_name'])) {
    $_SESSION['user_name'] = $currentUser['name'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $facility_id = $_POST['facility'] ?? '';
    $date = $_POST['date'] ?? '';
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $attendees = $_POST['attendees'] ?? '';
    $purpose = trim($_POST['purpose'] ?? '');
    $requirements = trim($_POST['requirements'] ?? '');

    if ($facility_id && $date && $start_time && $end_time && $attendees && $purpose) {
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, facility_id, date, start_time, end_time, attendees, purpose, requirements, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$_SESSION['user_id'], $facility_id, $date, $start_time, $end_time, $attendees, $purpose, $requirements]);
        $message = "Booking request submitted successfully. Status: pending.";
    } else {
        $message = "Please fill in all required fields.";
    }
}

// Fetch facilities
$stmt = $pdo->query("SELECT id, name FROM facilities ORDER BY name");
$facilities = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch current user's bookings
$stmt = $pdo->prepare("
    SELECT b.*, f.name AS facility_name 
    FROM bookings b 
    JOIN facilities f ON b.facility_id = f.id 
    WHERE b.user_id = ? 
    ORDER BY b.date DESC, b.start_time DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Community Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="logo">BAUST<span>Community</span></div>
    <nav class="nav">
        <a href="index.php">Home</a>
        <a href="booking.php">My Bookings</a>
        <span class="nav-user">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        <a href="logout.php" class="nav-auth">Logout</a>
    </nav>
</header>

<section class="section">
    <div class="section-title">
        <h2>Booking Dashboard</h2>
        <p>Submit a new booking request and view your existing bookings.</p>
    </div>

    <div class="form-container">
        <form method="post" class="booking-form">
            <?php if ($message): ?>
                <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="facility">Select Facility *</label>
                <select id="facility" name="facility" required>
                    <option value="">-- Choose a facility --</option>
                    <?php foreach ($facilities as $facility): ?>
                        <option value="<?php echo $facility['id']; ?>">
                            <?php echo htmlspecialchars($facility['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="date">Booking Date *</label>
                <input type="date" id="date" name="date" required>
            </div>

            <div class="form-group form-flex">
                <div>
                    <label for="start_time">Start Time *</label>
                    <input type="time" id="start_time" name="start_time" required>
                </div>
                <div>
                    <label for="end_time">End Time *</label>
                    <input type="time" id="end_time" name="end_time" required>
                </div>
            </div>

            <div class="form-group">
                <label for="attendees">Number of Attendees *</label>
                <input type="number" id="attendees" name="attendees" min="1" max="300" required>
            </div>

            <div class="form-group">
                <label for="purpose">Event Purpose *</label>
                <textarea id="purpose" name="purpose" rows="3" required placeholder="Describe your event"></textarea>
            </div>

            <div class="form-group">
                <label for="requirements">Special Requirements (optional)</label>
                <textarea id="requirements" name="requirements" rows="3" placeholder="Projector, sound system, refreshments, etc."></textarea>
            </div>

            <button type="submit" class="btn-primary">Submit Booking Request</button>
        </form>
    </div>
</section>

<section class="section section-alt">
    <div class="section-title">
        <h2>My Booking Requests</h2>
        <p>These records are stored in the database table <code>bookings</code>.</p>
    </div>
    <div class="table-container">
        <table class="schedule-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Facility</th>
                    <th>Time</th>
                    <th>Attendees</th>
                    <th>Purpose</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($bookings): ?>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['date']); ?></td>
                            <td><?php echo htmlspecialchars($booking['facility_name']); ?></td>
                            <td><?php echo htmlspecialchars(substr($booking['start_time'], 0, 5) . " - " . substr($booking['end_time'], 0, 5)); ?></td>
                            <td><?php echo htmlspecialchars($booking['attendees']); ?></td>
                            <td><?php echo htmlspecialchars($booking['purpose']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($booking['status'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No bookings found yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<footer class="footer">
    <p>© 2025 CommunityHub – University Community Center Booking System</p>
</footer>
</body>
</html>
