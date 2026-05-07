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
    $movie_id = (int)$_POST['movie_id'];
    $theater_id = (int)$_POST['theater_id'];
    $show_date = $_POST['show_date'];
    $show_time = $_POST['show_time'];
    $gold_price = (float)$_POST['gold_price'];
    $platinum_price = (float)$_POST['platinum_price'];
    $box_price = (float)$_POST['box_price'];
    mysqli_query($conn, "INSERT INTO shows (movie_id, theater_id, show_date, show_time, gold_price, platinum_price, box_price) VALUES ($movie_id, $theater_id, '$show_date', '$show_time', $gold_price, $platinum_price, $box_price)");
    $message = 'Show added!';
}

$movies = mysqli_query($conn, "SELECT * FROM movies");
$theaters = mysqli_query($conn, "SELECT * FROM theaters");
?>

<h2 class="text-center text-orange">Add Show</h2>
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
        <label class="form-label text-light">Theater</label>
        <select name="theater_id" class="form-control bg-dark text-light border-orange" required>
            <?php while ($theater = mysqli_fetch_assoc($theaters)): ?>
                <option value="<?php echo $theater['id']; ?>"><?php echo $theater['name']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label text-light">Show Date</label>
        <input type="date" name="show_date" class="form-control bg-dark text-light border-orange" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-light">Show Time</label>
        <input type="time" name="show_time" class="form-control bg-dark text-light border-orange" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-light">Gold Price</label>
        <input type="number" step="0.01" name="gold_price" class="form-control bg-dark text-light border-orange" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-light">Platinum Price</label>
        <input type="number" step="0.01" name="platinum_price" class="form-control bg-dark text-light border-orange" required>
    </div>
    <div class="mb-3">
        <label class="form-label text-light">Box Price</label>
        <input type="number" step="0.01" name="box_price" class="form-control bg-dark text-light border-orange" required>
    </div>
    <button type="submit" class="btn btn-primary">Add Show</button>
</form>

<?php include '../includes/footer.php'; ?>