<?php
$title = "Login - Computer Store";
require_once 'db.php';
require_once 'includes/header.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["is_admin"] = $user["is_admin"];

            header("Location: index.php");
            exit;
        } else {
            $message = "<div class='alert alert-danger'>Incorrect password.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Email not found.</div>";
    }
}
?>

<h2 class="mb-4">Login</h2>

<?php echo $message; ?>

<form method="POST" class="col-md-6">
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" required class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" required class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Login</button>
</form>

<?php require_once 'includes/footer.php'; ?>
