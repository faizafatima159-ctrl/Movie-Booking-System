<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
include '../config.php';
include '../includes/header.php';

$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM users WHERE role='user'"))['count'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM bookings"))['count'];
?>

<h2 class="text-center text-orange animate__animated animate__bounceIn">Admin Dashboard</h2>
<p class="text-center">Manage your movie booking system here.</p>

<div class="row text-center mt-4">
    <div class="col-md-4">
        <div class="card bg-dark text-light border-orange">
            <div class="card-body">
                <h5 class="card-title text-orange">Total Users</h5>
                <p class="card-text"><?php echo $total_users; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-dark text-light border-orange">
            <div class="card-body">
                <h5 class="card-title text-orange">Total Bookings</h5>
                <p class="card-text"><?php echo $total_bookings; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-dark text-light border-orange">
            <div class="card-body">
                <h5 class="card-title text-orange">Total Movies</h5>
                <p class="card-text"><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM movies"))['count']; ?></p>
            </div>
        </div>
    </div>
</div>

<h3 class="text-orange mt-5">Management Options</h3>
<ul class="list-group">
    <li class="list-group-item bg-dark text-light border-orange"><a href="add_theater.php" class="text-light hover-orange">Add Theater</a></li>
    <li class="list-group-item bg-dark text-light border-orange"><a href="edit_theater.php" class="text-light hover-orange">Edit/Delete Theater</a></li>
    <li class="list-group-item bg-dark text-light border-orange"><a href="add_movie.php" class="text-light hover-orange">Add Movie</a></li>
    <li class="list-group-item bg-dark text-light border-orange"><a href="edit_movie.php" class="text-light hover-orange">Edit/Delete Movie</a></li>
    <li class="list-group-item bg-dark text-light border-orange"><a href="add_show.php" class="text-light hover-orange">Add Show</a></li>
    <li class="list-group-item bg-dark text-light border-orange"><a href="edit_show.php" class="text-light hover-orange">Edit/Delete Show</a></li>
    <li class="list-group-item bg-dark text-light border-orange"><a href="view_users.php" class="text-light hover-orange">View Users</a></li>
    <li class="list-group-item bg-dark text-light border-orange"><a href="view_bookings.php" class="text-light hover-orange">View Bookings</a></li>
</ul>

<?php include '../includes/footer.php'; ?>