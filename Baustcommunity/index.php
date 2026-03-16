<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BAUST Community</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header / Navbar -->
    <header class="header">
        <div class="logo">BAUST<span>Community</span></div>
        <nav class="nav">
            <a href="index.php#home">Home</a>
            <a href="index.php#about">About</a>
            <a href="index.php#facilities">Facilities</a>
            <a href="<?php echo isset($_SESSION['user_id']) ? 'booking.php' : 'login.php'; ?>">Booking</a>
            <a href="index.php#schedule">Schedule</a>
            <a href="index.php#contact">Contact</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="nav-user">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php" class="nav-auth">Logout</a>
            <?php else: ?>
                <a href="login.php" class="nav-auth">Login</a>
                <a href="register.php" class="nav-auth nav-auth-outline">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Booking rooms for Meetings, Workshops and Events</h1>
            <p>Book halls, rooms and event spaces easily for your community programs, workshops and meetings.</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="booking.php" class="btn-primary">Go to Booking Dashboard</a>
            <?php else: ?>
                <a href="register.php" class="btn-primary">Create an Account</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="section-title">
            <h2>About Our BAUST Community</h2>
            <p>Bringing people together through activities, events and shared spaces.</p>
        </div>
        <div class="about-grid">
            <div class="card">
                <h3>Our Mission</h3>
                <p>
                    To provide safe, accessible and affordable facilities for 
                    students to host events, meetings and cultural activities.
                </p>
            </div>
            <div class="card">
                <h3>Who Can Book?</h3>
                <p>
                    BAUST University clubs,teachers, and community members 
                    can request bookings based on availability and center rules.
                </p>
            </div>
            <div class="card">
                <h3>Opening Hours</h3>
                <p>
                    Sunday – Thursday: 8:00 AM – 6:00 PM <br>
                    Friday – Saturday: 9:00 AM – 6:00 PM
                </p>
            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section id="facilities" class="section section-alt">
        <div class="section-title">
            <h2>Facilities Available</h2>
            <p>Choose the space that matches your event needs.</p>
        </div>
        <div class="facility-grid">
            <div class="card">
                <h3>Dr. Aazad miya hall</h3>
                <p>Capacity: 200 people<br>Suitable for conferences, cultural programs, seminars.</p>
            </div>
            <div class="card">
                <h3>Class Room</h3>
                <p>Capacity: 60 people<br>Perfect for club meetings, small workshops and group study.</p>
            </div>
            <div class="card">
                <h3>Computer Lab</h3>
                <p>Capacity: 60 people<br>Ideal for IT training, coding bootcamps and digital literacy classes.</p>
            </div>
            <div class="card">
                <h3>BAUST Cafeteria</h3>
                <p>Capacity: 150 people<br>Suitable for fairs, exhibitions and outdoor activities.</p>
            </div>
        </div>
    </section>

    <!-- Schedule Section -->
    <section id="schedule" class="section section-alt">
        <div class="section-title">
            <h2>Sample Weekly Booking Schedule</h2>
            <p>This is a static example timetable. In a real system, it would be generated dynamically.</p>
        </div>
        <div class="table-container">
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Facility</th>
                        <th>Event</th>
                        <th>Time</th>
                        <th>Organizer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Sunday</td>
                        <td>Dr. Aazad miya hall</td>
                        <td>Orientation Program</td>
                        <td>10:00 AM – 1:00 PM</td>
                        <td>Student Affairs Office</td>
                    </tr>
                    <tr>
                        <td>Monday</td>
                        <td>Class Room</td>
                        <td>Debate Club Meeting</td>
                        <td>4:00 PM – 6:00 PM</td>
                        <td>Debate Club</td>
                    </tr>
                    <tr>
                        <td>Tuesday</td>
                        <td>Computer Lab</td>
                        <td>Web Development Workshop</td>
                        <td>2:00 PM – 5:00 PM</td>
                        <td>IT Society</td>
                    </tr>
                    <tr>
                        <td>Wednesday</td>
                        <td>BAUST Cafeteria</td>
                        <td>Cultural Night Rehearsal</td>
                        <td>5:00 PM – 8:00 PM</td>
                        <td>Cultural Club</td>
                    </tr>
                    <tr>
                        <td>Thursday</td>
                        <td>Dr. Aazad miya hall</td>
                        <td>Research Seminar</td>
                        <td>11:00 AM – 2:00 PM</td>
                        <td>Research Cell</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
        <div class="section-title">
            <h2>Contact & Location</h2>
            <p>Reach out for queries about booking rules, availability and support.</p>
        </div>
        <div class="contact-grid">
            <div class="card">
                <h3>Contact Details</h3>
                <p>Email: baustcommunity@university.edu</p>
                <p>Phone: +880-1234-567890</p>
                <p>Office: BAUST Community, Main Campus</p>
            </div>
            <div class="card">
                <h3>Booking Guidelines</h3>
                <p>
                    All bookings must be submitted at least 3 days in advance. 
                    Priority is given to academic and community-oriented events. 
                    Please follow the center’s code of conduct and keep the space clean.
                </p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>© 2025 BAUST-Community – University Booking System</p>
        <p class="admin-link"><a href="admin_login.php">Admin Login</a></p>
    </footer>
</body>
</html>
