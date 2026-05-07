<?php
session_start();
if (!isset($_SESSION['user_id'])) header('Location: ../login.php');
include '../config.php';
include '../includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $movie_id = (int)$_POST['movie_id'];
    $user_id = $_SESSION['user_id'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);
    $rating = (int)$_POST['rating'];
    mysqli_query($conn, "INSERT INTO reviews (movie_id, user_id, review_text, rating) VALUES ($movie_id, $user_id, '$review_text', $rating)");
    $message = 'Review added!';
}

$movies = mysqli_query($conn, "SELECT * FROM movies");
?>

<h2 class="text-center text-orange">Add Review</h2>
<?php if ($message) echo '<div class="alert alert-success">' . $message . '</div>'; ?>
<form method="POST" class="w-50 mx-auto">
    <div class="mb-3">
        <label class="form-label text-light">Movie</label>
        <select name="movie_id" class="form-control bg-dark text-light border-orange" required>
            <?php while ($movie = mysqli_fetch_assoc($movies)): ?>
                <option value="<?php echo $movie['id']; ?>"><?php echo $movie['title']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label text-light">Review</label>
        <textarea name="review_text" class="form-control bg-dark text-light border-orange" required></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label text-light">Rating (1-5)</label>
        <input type="number" name="rating" min="1" max="5" class="form-control bg-dark text-light border-orange" required>
    </div>
    <button type="submit" class="btn btn-primary">Add Review</button>
</form>

<?php include '../includes/footer.php'; ?>