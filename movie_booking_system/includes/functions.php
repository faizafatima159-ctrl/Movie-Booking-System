<?php
// includes/functions.php

// Function to calculate price with kid concession (age 3-12: 50% off)
function calculatePrice($base_price, $age) {
    if ($age >= 3 && $age <= 12) {
        return $base_price * 0.5;  // 50% discount
    }
    return $base_price;
}

// Function to validate email (basic check)
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to get user details by ID
function getUserById($conn, $user_id) {
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

// Function to get average rating for a movie
function getAverageRating($conn, $movie_id) {
    $query = "SELECT AVG(rating) AS avg_rating FROM reviews WHERE movie_id = $movie_id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return round($row['avg_rating'], 1);  // Round to 1 decimal
}

// Add more functions as needed, e.g., for seat availability, etc.
?>