<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
include '../config.php';
include '../includes/header.php';

$message = '';
$shows = mysqli_query($conn, "SELECT * FROM shows");
$movies = mysqli_query($conn, "SELECT id, title FROM movies"); // For dropdown
$theaters = mysqli_query($conn, "SELECT id, name FROM theaters"); // For dropdown

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $movie_id = (int)$_POST['movie_id'];
        $theater_id = (int)$_POST['theater_id'];
        $show_date = $_POST['show_date'];
        $show_time = $_POST['show_time'];
        $gold_price = (float)$_POST['gold_price'];
        $platinum_price = (float)$_POST['platinum_price'];
        $box_price = (float)$_POST['box_price'];
        mysqli_query($conn, "UPDATE shows SET movie_id=$movie_id, theater_id=$theater_id, show_date='$show_date', show_time='$show_time', gold_price=$gold_price, platinum_price=$platinum_price, box_price=$box_price WHERE id=$id");
        $message = 'Show updated!';
    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        mysqli_query($conn, "DELETE FROM shows WHERE id=$id");
        $message = 'Show deleted!';
    }
}
?>

<h2 class="text-center text-orange">Edit/Delete Show</h2>
<?php if ($message) echo '<div class="alert alert-success">' . $message . '</div>'; ?>

<table class="table table-dark table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Movie</th>
            <th>Theater</th>
            <th>Show Date</th>
            <th>Show Time</th>
            <th>Gold Price</th>
            <th>Platinum Price</th>
            <th>Box Price</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($show = mysqli_fetch_assoc($shows)): ?>
            <tr>
                <form method="POST" style="display: contents;">
                    <td><?php echo $show['id']; ?><input type="hidden" name="id" value="<?php echo $show['id']; ?>"></td>
                    <td>
                        <select name="movie_id" class="form-control bg-dark text-light border-orange" style="width:120px;">
                            <?php mysqli_data_seek($movies, 0); while ($movie = mysqli_fetch_assoc($movies)): ?>
                                <option value="<?php echo $movie['id']; ?>" <?php if ($movie['id'] == $show['movie_id']) echo 'selected'; ?>><?php echo $movie['title']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </td>
                    <td>
                        <select name="theater_id" class="form-control bg-dark text-light border-orange" style="width:120px;">
                            <?php mysqli_data_seek($theaters, 0); while ($theater = mysqli_fetch_assoc($theaters)): ?>
                                <option value="<?php echo $theater['id']; ?>" <?php if ($theater['id'] == $show['theater_id']) echo 'selected'; ?>><?php echo $theater['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </td>
                    <td><input type="date" name="show_date" value="<?php echo $show['show_date']; ?>" class="form-control bg-dark text-light border-orange" style="width:120px;"></td>
                    <td><input type="time" name="show_time" value="<?php echo $show['show_time']; ?>" class="form-control bg-dark text-light border-orange" style="width:100px;"></td>
                    <td><input type="number" step="0.01" name="gold_price" value="<?php echo $show['gold_price']; ?>" class="form-control bg-dark text-light border-orange" style="width:80px;"></td>
                    <td><input type="number" step="0.01" name="platinum_price" value="<?php echo $show['platinum_price']; ?>" class="form-control bg-dark text-light border-orange" style="width:80px;"></td>
                    <td><input type="number" step="0.01" name="box_price" value="<?php echo $show['box_price']; ?>" class="form-control bg-dark text-light border-orange" style="width:80px;"></td>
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