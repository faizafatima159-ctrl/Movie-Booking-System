<?php
session_start();
include 'config.php';
include 'includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $age = (int)$_POST['age'];

    // Email duplicate check
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = '<div class="alert alert-danger">Email already exists!</div>';
    } else {
        $query = "INSERT INTO users (name, email, password, age) VALUES ('$name', '$email', '$password', $age)";
        if (mysqli_query($conn, $query)) {
            $message = '<div class="alert alert-success">Registration successful! <a href="login.php">Login here</a></div>';
        } else {
            $message = '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
        }
    }
}
?>

<h2 class="text-center">Register</h2>
<?php echo $message; ?>
<form method="POST" class="w-50 mx-auto">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Age</label>
        <input type="number" name="age" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Register</button>
</form>

<?php include 'includes/footer.php'; ?>