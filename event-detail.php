<?php
include 'includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: events.php");
    exit();
}

$event_id = $_GET['id'];
$query = "SELECT * FROM events WHERE id = $event_id";
$result = mysqli_query($conn, $query);
$event = mysqli_fetch_assoc($result);

if (!$event) {
    header("Location: event.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $event['event_title']; ?> | EventSys</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="index.php">EventSys</a>
            </div>
            <nav class="navbar">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="events.php">Events</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </nav>
            <div class="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

    <!-- Event Details Section -->
    <section class="event-details">
        <div class="container">
            <div class="event-details-grid">
                <div class="event-image">
                    <img src="assets/images/<?php echo $event['event_image']; ?>" alt="<?php echo $event['event_title']; ?>">
                </div>
                <div class="event-info">
                    <h1><?php echo $event['event_title']; ?></h1>
                    <div class="event-meta">
                        <p><i class="fas fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($event['event_date'])); ?></p>
                        <p><i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($event['event_time'])); ?></p>
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo $event['event_location']; ?></p>
                        <p><i class="fas fa-tag"></i> <?php echo ucfirst($event['event_category']); ?></p>
                    </div>
                    <div class="event-description">
                        <h3>About This Event</h3>
                        <p><?php echo $event['event_description']; ?></p>
                    </div>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <form action="includes/book-event.php" method="POST">
                            <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                            <button type="submit" class="btn">Book Now</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn">Login to Book</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>EventSys</h3>
                    <p>Professional event management for all occasions.</p>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="events.php">Events</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Event St, City</p>
                    <p><i class="fas fa-phone"></i> +123 456 7890</p>
                    <p><i class="fas fa-envelope"></i> info@eventsys.com</p>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 EventSys. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>