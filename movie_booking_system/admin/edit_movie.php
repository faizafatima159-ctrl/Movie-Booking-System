<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
include '../config.php';
include '../includes/header.php';

$message = '';
$movies = mysqli_query($conn, "SELECT * FROM movies");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $trailer_url = trim($_POST['trailer_url']);
        $poster = trim($_POST['poster']);
        
        // Validation
        if (empty($title) || empty($description) || empty($trailer_url) || empty($poster)) {
            $message = 'All fields are required!';
        } else {
            $title = mysqli_real_escape_string($conn, $title);
            $description = mysqli_real_escape_string($conn, $description);
            $trailer_url = mysqli_real_escape_string($conn, $trailer_url);
            $poster = mysqli_real_escape_string($conn, $poster);
            mysqli_query($conn, "UPDATE movies SET title='$title', description='$description', trailer_url='$trailer_url', poster='$poster' WHERE id=$id");
            $message = 'Movie updated!';
        }
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        mysqli_query($conn, "DELETE FROM movies WHERE id=$id");
        $message = 'Movie deleted!';
    }
}
?>

<h2 class="text-center text-orange">Edit/Delete Movie</h2>
<?php if ($message) echo '<div class="alert alert-' . (strpos($message, 'required') ? 'danger' : 'success') . '">' . $message . '</div>'; ?>

<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Trailer URL</th>
            <th>Poster</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($movie = mysqli_fetch_assoc($movies)): ?>
            <tr>
                <form method="POST" style="display: contents;">
                    <td><?php echo $movie['id']; ?><input type="hidden" name="id" value="<?php echo $movie['id']; ?>"></td>
                    <td><input type="text" name="title" value="<?php echo $movie['title']; ?>" class="form-control bg-dark text-light border-orange" style="width:150px;" required></td>
                    <td><textarea name="description" class="form-control bg-dark text-light border-orange" style="width:200px;" required><?php echo $movie['description']; ?></textarea></td>
                    <td><input type="url" name="trailer_url" value="<?php echo $movie['trailer_url']; ?>" class="form-control bg-dark text-light border-orange" style="width:200px;" required></td>
                    <td><input type="url" name="poster" value="<?php echo $movie['poster']; ?>" class="form-control bg-dark text-light border-orange" style="width:150px;" required></td>
                    <td>
                        <button type="submit" name="edit" class="btn btn-primary btn-sm">Edit</button>
                        <button type="submit" name="delete" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>