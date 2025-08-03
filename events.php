<?php
include 'includes/db.php';

// Get events based on category filter if set
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = "SELECT * FROM events WHERE event_date >= CURDATE()";

if ($category != 'all') {
    $query .= " AND event_category = '$category'";
}

if (!empty($search)) {
    $query .= " AND (event_title LIKE '%$search%' OR event_description LIKE '%$search%')";
}

$query .= " ORDER BY event_date ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events | EventSys</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .events-header {
            text-align: center;
            padding: 60px 0 40px;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/images/events-bg.jpg');
            background-size: cover;
            background-position: center;
            color: white;
        }
        
        .events-header h1 {
            font-size: 36px;
            margin-bottom: 20px;
        }
        
        .events-filter {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .filter-group {
            margin: 0 10px;
        }
        
        .filter-group select, .filter-group input {
            padding: 10px 15px;
            border-radius: 5px;
            border: none;
            font-family: 'Poppins', sans-serif;
        }
        
        .filter-group button {
            padding: 10px 20px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            padding: 40px 0;
        }
        
        .event-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .event-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .event-info {
            padding: 20px;
        }
        
        .event-info h3 {
            margin-bottom: 10px;
            font-size: 22px;
        }
        
        .event-meta {
            margin-bottom: 15px;
        }
        
        .event-meta p {
            margin-bottom: 8px;
            color: #666;
            display: flex;
            align-items: center;
        }
        
        .event-meta i {
            margin-right: 10px;
            color: var(--primary-color);
        }
        
        .no-events {
            text-align: center;
            grid-column: 1 / -1;
            padding: 50px 0;
        }
        
        @media (max-width: 768px) {
            .events-filter {
                flex-direction: column;
                align-items: center;
            }
            
            .filter-group {
                margin: 5px 0;
                width: 80%;
            }
            
            .filter-group select, .filter-group input {
                width: 100%;
            }
            
            .events-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
                    <li><a href="events.php" class="active">Events</a></li>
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

    <!-- Events Header -->
    <section class="events-header">
        <div class="container">
            <h1>Upcoming Events</h1>
            <p>Find and book events for weddings, funerals, and workshops</p>
        </div>
    </section>

    <!-- Events Filter -->
    <div class="container">
        <form action="events.php" method="GET" class="events-filter">
            <div class="filter-group">
                <select name="category" id="category">
                    <option value="all" <?php echo $category == 'all' ? 'selected' : ''; ?>>All Categories</option>
                    <option value="wedding" <?php echo $category == 'wedding' ? 'selected' : ''; ?>>Weddings</option>
                    <option value="funeral" <?php echo $category == 'funeral' ? 'selected' : ''; ?>>Funerals</option>
                    <option value="workshop" <?php echo $category == 'workshop' ? 'selected' : ''; ?>>Workshops</option>
                </select>
            </div>
            <div class="filter-group">
                <input type="text" name="search" placeholder="Search events..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="filter-group">
                <button type="submit">Filter</button>
            </div>
        </form>
    </div>

    <!-- Events Grid -->
    <div class="container">
        <div class="events-grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="event-card">
                        <img src="assets/images/<?php echo $row['event_image']; ?>" alt="<?php echo $row['event_title']; ?>">
                        <div class="event-info">
                            <h3><?php echo $row['event_title']; ?></h3>
                            <div class="event-meta">
                                <p><i class="fas fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($row['event_date'])); ?></p>
                                <p><i class="fas fa-clock"></i> <?php echo date('h:i A', strtotime($row['event_time'])); ?></p>
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo $row['event_location']; ?></p>
                                <p><i class="fas fa-tag"></i> <?php echo ucfirst($row['event_category']); ?></p>
                            </div>
                            <a href="event-details.php?id=<?php echo $row['id']; ?>" class="btn">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-events">
                    <h3>No events found matching your criteria</h3>
                    <p>Try adjusting your filters or check back later for new events</p>
                    <a href="events.php" class="btn">Reset Filters</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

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