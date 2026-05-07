<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
include '../config.php';
include '../includes/header.php';

$message = '';
$theaters = mysqli_query($conn, "SELECT * FROM theaters");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $location = mysqli_real_escape_string($conn, $_POST['location']);
        $capacity = (int)$_POST['capacity'];
        mysqli_query($conn, "UPDATE theaters SET name='$name', location='$location', capacity=$capacity WHERE id=$id");
        $message = 'Theater updated!';
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        mysqli_query($conn, "DELETE FROM theaters WHERE id=$id");
        $message = 'Theater deleted!';
    }
}
?>

<h2 class="text-center text-orange">Edit/Delete Theater</h2>
<?php if ($message) echo '<div class="alert alert-success">' . $message . '</div>'; ?>

<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Location</th>
            <th>Capacity</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($theater = mysqli_fetch_assoc($theaters)): ?>
            <tr>
                <td><?php echo $theater['id']; ?></td>
                <td><?php echo $theater['name']; ?></td>
                <td><?php echo $theater['location']; ?></td>
                <td><?php echo $theater['capacity']; ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $theater['id']; ?>">
                        <input type="text" name="name" value="<?php echo $theater['name']; ?>" class="form-control bg-dark text-light border-orange" style="width:100px; display:inline;">
                        <input type="text" name="location" value="<?php echo $theater['location']; ?>" class="form-control bg-dark text-light border-orange" style="width:100px; display:inline;">
                        <input type="number" name="capacity" value="<?php echo $theater['capacity']; ?>" class="form-control bg-dark text-light border-orange" style="width:80px; display:inline;">
                        <button type="submit" name="edit" class="btn btn-primary btn-sm">Edit</button>
                        <button type="submit" name="delete" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>