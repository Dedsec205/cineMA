<?php
session_start();
include 'db_connect.php';

$message = '';
$message_type = '';
$token = isset($_GET['token']) ? $conn->real_escape_string($_GET['token']) : '';
$show_form = false;

if (!$token) {
    header("Location: login.php");
    exit();
}

// Validate token
$sql = "SELECT id FROM users WHERE reset_token = '$token' AND reset_expiry > NOW()";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $show_form = true;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        if ($password === $confirm_password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE users SET password = '$hashed_password', reset_token = NULL, reset_expiry = NULL WHERE id = '{$user['id']}'";
            
            if ($conn->query($update_sql)) {
                $message = "Password reset successfully! You can now log in.";
                $message_type = "success";
                $show_form = false;
            } else {
                $message = "Something went wrong. Please try again.";
                $message_type = "error";
            }
        } else {
            $message = "Passwords do not match.";
            $message_type = "error";
        }
    }
} else {
    $message = "This reset link is invalid or has expired.";
    $message_type = "error";
    $show_form = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - cineMA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <a href="index.php" class="auth-logo">cine<span>MA</span></a>
        
        <div class="auth-card">
            <div class="auth-header">
                <h2>Set New Password</h2>
                <p>Please enter your new password below</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($show_form): ?>
                <form action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>" method="POST">
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" name="password" class="form-input" placeholder="Min 6 characters" required minlength="6">
                        <i class="fas fa-lock form-icon"></i>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-input" placeholder="Repeat password" required minlength="6">
                        <i class="fas fa-lock form-icon"></i>
                    </div>

                    <button type="submit" class="btn-auth">Update Password</button>
                </form>
            <?php endif; ?>

            <div class="auth-footer">
                Back to <a href="login.php">Log In</a>
            </div>
        </div>
    </div>
</body>
</html>
