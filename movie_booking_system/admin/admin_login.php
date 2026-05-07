<?php
session_start();
include '../config.php';
include '../includes/header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='admin'");
    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'admin';
            header('Location: admin_dashboard.php');
        } else {
            $message = '<div class="alert alert-danger">Invalid password</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">Admin not found</div>';
    }
}
?>

<h2 class="text-center">Admin Login</h2>
<?php echo $message; ?>
<form method="POST" class="w-50 mx-auto">
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Login</button>
</form>

<?php include '../includes/footer.php'; ?>