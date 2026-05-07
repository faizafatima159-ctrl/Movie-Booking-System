<?php
session_start(); 
include 'config.php'; 
include 'includes/header.php'; 


if (!isset($_SESSION['user_id'])) {
    header("Location: register.php");
    exit();
}

// Movie ID check
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo '<div class="alert alert-danger">Invalid movie</div>';
    include 'includes/footer.php';
    exit();
}

$movie_id = (int)$_GET['id']; 
$user_id = (int)$_SESSION['user_id']; 

// Movie database fetch
$movie = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM movies WHERE id = $movie_id")
);

//  movie error 
if (!$movie) {
    echo '<div class="alert alert-danger">Movie not found</div>';
    include 'includes/footer.php';
    exit();
}

// User age fetch 
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT age FROM users WHERE id = $user_id")
);
$user_age = $user['age'];  


$filter_date = isset($_GET['date']) ? $_GET['date'] : '';

// Shows  data fetch with theater name
$shows_sql = "SELECT s.*, t.name AS theater
              FROM shows s
              JOIN theaters t ON s.theater_id = t.id
              WHERE s.movie_id = $movie_id";

if (!empty($filter_date)) {
    $shows_sql .= " AND s.show_date = '$filter_date'"; 
}

$shows_result = mysqli_query($conn, $shows_sql);

// store shows in array
$shows = [];
while ($row = mysqli_fetch_assoc($shows_result)) {
    $shows[] = $row;
}

$num_shows = count($shows); 
$message = ''; 

// Booking logic if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book'])) {
    $show_id = (int)$_POST['show_id'];  
    $class = $_POST['class']; 
    $seats_input = mysqli_real_escape_string($conn, $_POST['seats']); 
    $seats = explode(',', $seats_input); //  (e.g., A1,A2)

    // fetch Show date
    $show = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM shows WHERE id = $show_id")
    );

    // Price calculate on the basis of class
    $price = ($class == 'gold') ? $show['gold_price']
           : (($class == 'platinum') ? $show['platinum_price'] : $show['box_price']);

    // 50% discount
    if ($user_age >= 3 && $user_age <= 12) {
        $price *= 0.5;
    }

    $total_price = $price * count($seats); // Total price calculation

    // Check if seats are available
    $available = true;
    foreach ($seats as $seat) {
        $seat = trim($seat); // remove Extra spaces
        $check = mysqli_query(
            $conn,
            "SELECT id FROM seat_availability
             WHERE show_id = $show_id
             AND seat_number = '$seat'
             AND status = 'booked'"
        );
        if (mysqli_num_rows($check) > 0) {
            $available = false; 
            break;
        }
    }

    //  seat inavailability error message
    if (!$available) {
        $message = '<div class="alert alert-danger">Some seats already booked</div>';
    } else {
        // insert booking in database
        mysqli_query(
            $conn,
            "INSERT INTO bookings (user_id, show_id, seats, total_price, class, status)
             VALUES ($user_id, $show_id, '$seats_input', $total_price, '$class', 'booked')" // set Status as 'booked'
        );

        // Seat availability update
        foreach ($seats as $seat) {
            $seat = trim($seat);
            mysqli_query(
                $conn,
                "INSERT INTO seat_availability (show_id, seat_number, status)
                 VALUES ($show_id, '$seat', 'booked')"
            );
        }

        $message = '<div class="alert alert-success">Booking successful!</div>'; // Success message
    }
}

// Review submit logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_review'])) {
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']); 
    $rating = (int)$_POST['rating']; // converting ratings into integer
    mysqli_query($conn, "INSERT INTO reviews (movie_id, user_id, review_text, rating) VALUES ($movie_id, $user_id, '$review_text', $rating)");
    $message = '<div class="alert alert-success">Review added!</div>'; // Success message
}
?>

<!-- Movie title and description-->
<h2 class="text-orange"><?php echo $movie['title']; ?></h2>
<p class="text-light"><?php echo $movie['description']; ?></p>

<!-- Trailer iframe -->
<iframe width="100%" height="300"
        src="<?php echo $movie['trailer_url']; ?>"
        frameborder="0" allowfullscreen
        class="rounded mb-4"></iframe>

<!-- Date filter form -->
<h3 class="text-orange">Filter Shows by Date</h3>
<form method="GET" class="mb-4">
    <input type="hidden" name="id" value="<?php echo $movie_id; ?>">
    <label class="form-label text-light">Select Date</label>
    <input type="date"
           name="date"
           class="form-control bg-dark text-light border-orange"
           value="<?php echo $filter_date; ?>">
    <button class="btn btn-primary mt-2">Filter</button>
</form>

<!-- Booking form -->
<h3 class="text-orange">Book Ticket</h3>
<div class="alert alert-info">Kids (3–12) get 50% discount</div>

<?php echo $message; ?> <!-- Show message (success/error) -->

<form method="POST" class="w-50 mx-auto">
    <input type="hidden" name="book" value="1">

    <div class="mb-3">
        <label class="form-label text-light">Select Show</label>
        <select name="show_id"
                class="form-control bg-dark text-light border-orange"
                required>
            <?php if ($num_shows > 0): ?>
                <?php foreach ($shows as $show): ?>
                    <option value="<?php echo $show['id']; ?>">
                        <?php echo $show['theater'].' - '.$show['show_date'].' '.$show['show_time']; ?>
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option disabled>No shows available for selected date</option>
            <?php endif; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label text-light">Class</label>
        <select name="class"
                class="form-control bg-dark text-light border-orange">
            <option value="gold">Gold</option>
            <option value="platinum">Platinum</option>
            <option value="box">Box</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label text-light">Seats</label>
        <input type="text"
               name="seats"
               class="form-control bg-dark text-light border-orange"
               placeholder="A1,A2"
               required>
    </div>

    <button class="btn btn-primary w-100">Book Now</button>
</form>

<!-- Reviews display -->
<h3 class="text-orange">Reviews</h3>
<?php
$reviews = mysqli_query($conn, "SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.movie_id = $movie_id");
if (mysqli_num_rows($reviews) > 0) {
    while ($review = mysqli_fetch_assoc($reviews)) {
        echo '<div class="card bg-dark text-light border-orange mb-2"><div class="card-body"><h6>' . $review['name'] . ' - ' . $review['rating'] . '/5 ⭐</h6><p>' . $review['review_text'] . '</p></div></div>';
    }
} else {
    echo '<p>No reviews yet.</p>';
}
?>

<!-- Add review form -->
<h3 class="text-orange">Add Your Review</h3>
<form method="POST" class="w-50 mx-auto">
    <input type="hidden" name="add_review" value="1">
    <div class="mb-3">
        <label class="form-label text-light">Review</label>
        <textarea name="review_text" class="form-control bg-dark text-light border-orange" required></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label text-light">Rating (1-5)</label>
        <input type="number" name="rating" min="1" max="5" class="form-control bg-dark text-light border-orange" required>
    </div>
    <button type="submit" class="btn btn-primary">Submit Review</button>
</form>

<?php include 'includes/footer.php'; ?> 