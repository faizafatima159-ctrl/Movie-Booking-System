<?php
// admin/add_movie.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
include '../config.php';
include '../includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $trailer_url = mysqli_real_escape_string($conn, $_POST['trailer_url']);
    $poster = mysqli_real_escape_string($conn, $_POST['poster']);  

    $query = "INSERT INTO movies (title, description, trailer_url, poster) VALUES ('$title', '$description', '$trailer_url', '$poster')";
    if (mysqli_query($conn, $query)) {
        $message = '<div class="alert alert-success">Movie added successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
    }
}
?>

<h2 class="text-center">Add Movie</h2>
<?php echo $message; ?>
<form method="POST" class="w-50 mx-auto">
    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
        <label>Trailer URL (YouTube Embed)</label>
        <input type="url" name="trailer_url" class="form-control" placeholder="e.g., https://www.youtube.com/embed/VIDEO_ID" required>
    </div>
    <div class="mb-3">
        <label>Poster Image URL</label>
        <input type="url" name="poster" class="form-control" placeholder="e.g., https://example.com/poster.jpg" required>
    </div>
    <button type="submit" class="btn btn-success">Add Movie</button>
</form>

<?php include '../includes/footer.php'; ?>