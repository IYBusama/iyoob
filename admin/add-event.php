<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $time = mysqli_real_escape_string($conn, $_POST['time']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    // Handle file upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if image file is a actual image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            // Generate unique filename
            $image = uniqid() . '.' . $imageFileType;
            $target_file = $target_dir . $image;
            
            // Check file size (max 2MB)
            if ($_FILES["image"]["size"] > 2000000) {
                $error = "Sorry, your file is too large (max 2MB).";
            } elseif (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $error = "Sorry, there was an error uploading your file.";
            }
        } else {
            $error = "File is not an image.";
        }
    } else {
        $error = "Please select an image for the event.";
    }
    
    if (empty($error)) {
        $query = "INSERT INTO events (event_title, event_description, event_date, event_time, event_location, event_category, event_image) 
                  VALUES ('$title', '$description', '$date', '$time', '$location', '$category', '$image')";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['success_message'] = "Event added successfully!";
            header("Location: events.php");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event | EventSys Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Reuse admin styles from dashboard */
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* ... (same sidebar styles as dashboard) ... */
        
        .main-content {
            flex: 1;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group input[type="text"],
        .form-group input[type="date"],
        .form-group input[type="time"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-group textarea {
            min-height: 150px;
        }
        
        .form-group .file-input {
            display: none;
        }
        
        .form-group .file-label {
            display: inline-block;
            padding: 10px 15px;
            background: #f0f0f0;
            border: 1px dashed #ccc;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .form-group .file-label:hover {
            background: #e0e0e0;
        }
        
        .form-group .file-name {
            margin-left: 10px;
            font-size: 14px;
            color: #666;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: white;
        }
        
        .error {
            color: var(--danger-color);
            margin-bottom: 20px;
            padding: 10px;
            background: #f8d7da;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar (same as dashboard) -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>EventSys Admin</h3>
            </div>
            <div class="sidebar-menu">
                <ul>
                    <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="events.php" class="active"><i class="fas fa-calendar-alt"></i> Events</a></li>
                    <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="bookings.php"><i class="fas fa-ticket-alt"></i> Bookings</a></li>
                    <li><a href="../index.php"><i class="fas fa-home"></i> Back to Site</a></li>
                    <li><a href="../includes/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h2>Add New Event</h2>
                <div class="user-info">
                    <img src="https://via.placeholder.com/40" alt="User">
                    <span><?php echo $_SESSION['username']; ?> (Admin)</span>
                </div>
            </div>
            
            <div class="form-container">
                <?php if (!empty($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form action="add-event.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Event Title</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Event Description</label>
                        <textarea id="description" name="description" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">Event Date</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="time">Event Time</label>
                        <input type="time" id="time" name="time" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Event Location</label>
                        <input type="text" id="location" name="location" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Event Category</label>
                        <select id="category" name="category" required>
                            <option value="wedding">Wedding</option>
                            <option value="funeral">Funeral</option>
                            <option value="workshop">Workshop</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Event Image</label>
                        <input type="file" id="image" name="image" class="file-input" required>
                        <label for="image" class="file-label"><i class="fas fa-upload"></i> Choose Image</label>
                        <span class="file-name">No file chosen</span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Add Event</button>
                    <a href="events.php" class="btn" style="background: #ccc; color: #333; margin-left: 10px;">Cancel</a>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Show selected file name
        document.getElementById('image').addEventListener('change', function(e) {
            var fileName = e.target.files[0] ? e.target.files[0].name : "No file chosen";
            document.querySelector('.file-name').textContent = fileName;
        });
    </script>
</body>
</html>