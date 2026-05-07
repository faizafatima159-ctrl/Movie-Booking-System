<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
include '../config.php';
include '../includes/header.php';

$bookings = mysqli_query($conn, "SELECT b.*, u.name AS user_name, m.title AS movie_title FROM bookings b JOIN users u ON b.user_id = u.id JOIN movies m ON b.show_id IN (SELECT id FROM shows WHERE movie_id = m.id) ORDER BY b.id ASC");

?>

<h2 class="text-center text-orange">View Bookings</h2>
<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Movie</th>
            <th>Class</th>
            <th>Price</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($booking = mysqli_fetch_assoc($bookings)): ?>
            <tr>
                <td><?php echo $booking['id']; ?></td>
                <td><?php echo $booking['user_name']; ?></td>
                <td><?php echo $booking['movie_title']; ?></td>
                <td><?php echo $booking['class']; ?></td>
                <td><?php echo $booking['total_price']; ?></td>
                <td><?php echo $booking['status'] ? $booking['status'] : 'Not Set'; ?></td>  
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>