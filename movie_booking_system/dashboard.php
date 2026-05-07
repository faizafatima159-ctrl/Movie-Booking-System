<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

//security
if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    header('Location: admin/admin_dashboard.php');
    exit();
}

include 'config.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];
$bookings = mysqli_query($conn, "SELECT b.*, m.title, s.show_date, s.show_time FROM bookings b JOIN shows s ON b.show_id = s.id JOIN movies m ON s.movie_id = m.id WHERE b.user_id = $user_id");
?>

<h2>Your Bookings</h2>
<a href="index.php" class="btn btn-primary mb-3">Browse Movies</a>  
<table class="table">
    <thead>
        <tr>
            <th>Movie</th>
            <th>Date</th>
            <th>Time</th>
            <th>Class</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($booking = mysqli_fetch_assoc($bookings)): ?>
            <tr>
                <td><?php echo htmlspecialchars($booking['title']); ?></td>
                <td><?php echo htmlspecialchars($booking['show_date']); ?></td>
                <td><?php echo htmlspecialchars($booking['show_time']); ?></td>
                <td><?php echo htmlspecialchars($booking['class']); ?></td>
                <td><?php echo htmlspecialchars($booking['total_price']); ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>