<?php
session_start();
include 'config.php';
include 'includes/header.php';

// Fetch movies
$movies = mysqli_query($conn, "SELECT DISTINCT * FROM movies");
?>

<!-- Hero Section -->
<section class="hero animate__animated animate__fadeIn">
    <div class="container">
        <h1>Welcome to Ultimate Movie Booking System</h1>
        <p>Book your favorite movies in advance! Watch stunning trailers, read reviews, and enjoy exclusive deals on Gold, Platinum, and Box seats. No more queues—sit back and enjoy the show from your couch!</p>
        <a href="#movies" class="btn btn-primary btn-lg">Explore Movies</a>
    </div>
</section>

<!-- Carousel for Movie Banners/Images -->
<div id="movieCarousel" class="carousel slide mt-5" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="assets/images/banner1.jpg" class="d-block w-100" alt="Movie Banner 1">
            <div class="carousel-caption d-none d-md-block">
                <h5>Blockbuster Hits Await!</h5>
                <p>Book now for the latest releases.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="assets/images/banner2.jpg" class="d-block w-100" alt="Movie Banner 2">
            <div class="carousel-caption d-none d-md-block">
                <h5>Exclusive Trailers & Reviews</h5>
                <p>Watch and decide before booking.</p>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#movieCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#movieCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
</div>

<!-- Featured Movies Section -->
<section id="movies" class="mt-5">
    <h2 class="text-center text-orange animate__animated animate__bounceIn">Featured Movies</h2>
    <p class="text-center">Discover top-rated movies with trailers and reviews. Book your seats now!</p>
    <div class="row">
        <?php while ($movie = mysqli_fetch_assoc($movies)): ?>
            <div class="col-md-4 mb-4 animate__animated animate__zoomIn">
                <div class="card h-100">
                    <img src="<?php echo $movie['poster']; ?>" class="card-img-top" alt="Poster" style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title text-orange"><?php echo $movie['title']; ?></h5>
                        <p class="card-text text-light"><?php echo substr($movie['description'], 0, 100); ?>...</p>
                        <p class="text-warning">⭐ Rating: <?php echo $movie['rating']; ?>/5</p>
                        <iframe width="100%" height="150" src="<?php echo $movie['trailer_url']; ?>" frameborder="0" allowfullscreen class="rounded mb-3"></iframe>
                        
                        <?php if (isset($_SESSION['user_id'])) { ?>
                            <a href="movie_details.php?id=<?php echo $movie['id']; ?>" class="btn btn-primary w-100">Book Now</a>
                        <?php } else { ?>
                            <a href="register.php" class="btn btn-primary w-100">Book Now</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="features">
    <div class="container">
        <h2 class="text-center text-orange">Why Choose Our Movie Booking System?</h2>
        <div class="row text-center mt-4">
            <div class="col-md-4 animate__animated animate__fadeInUp">
                <div class="feature-icon">🎟️</div>
                <h5>Easy Booking</h5>
                <p>Select seats, pay online, and get instant confirmation. No more queues!</p>
            </div>
            <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                <div class="feature-icon">🎥</div>
                <h5>Watch Trailers</h5>
                <p>Preview movies with HD trailers and user reviews before booking.</p>
            </div>
            <div class="col-md-4 animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                <div class="feature-icon">💺</div>
                <h5>Multiple Classes</h5>
                <p>Choose Gold, Platinum, or Box seats with special kid discounts (ages 3-12 get 50% off).</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>