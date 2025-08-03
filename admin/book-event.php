<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['event_id'])) {
    $user_id = $_SESSION['user_id'];
    $event_id = mysqli_real_escape_string($conn, $_POST['event_id']);
    
    // Check if booking already exists
    $query = "SELECT * FROM bookings WHERE user_id = $user_id AND event_id = $event_id";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $_SESSION['error_message'] = "You have already booked this event";
    } else {
        // Create new booking
        $query = "INSERT INTO bookings (user_id, event_id) VALUES ($user_id, $event_id)";
        if (mysqli_query($conn, $query)) {
            $_SESSION['success_message'] = "Event booked successfully!";
        } else {
            $_SESSION['error_message'] = "Error: " . mysqli_error($conn);
        }
    }
    
    header("Location: event-details.php?id=$event_id");
    exit();
} else {
    header("Location: events.php");
    exit();
}
?>