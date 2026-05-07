<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
include '../config.php';
include '../includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $capacity = (int)$_POST['capacity'];
    mysqli_query($conn, "INSERT INTO theaters (name, location, capacity) VALUES ('$name', '$location', $capacity)");
    $message = '<div class="alert alert-success">Theater added!</div>';
}
?>

<h2 class="text-center text-orange">Add Theater</h2>
<?php echo $message; ?>
<form method="POST" class="w-50 mx-auto">
    <div class="mb-3">
        <label class="form-label text-light">Name</label>
        <input type="text" name="name" class="form-control bg-dark text-light border-orange" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-light">Location</label>
        <input type="text" name="location" class="form-control bg-dark text-light border-orange" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-light">Capacity</label>
        <input type="number" name="capacity" class="form-control bg-dark text-light border-orange" required>
    </div>
    <button type="submit" class="btn btn-primary">Add</button>
</form>

<?php include '../includes/footer.php'; ?>