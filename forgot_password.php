<?php
session_start();
include 'db_connect.php';

$message = '';
$message_type = '';
$reset_link = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string(trim($_POST['email']));

    $sql = "SELECT id, username FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $update_sql = "UPDATE users SET reset_token = '$token', reset_expiry = '$expiry' WHERE id = '{$user['id']}'";
        if ($conn->query($update_sql)) {
            $message = "A password reset link has been generated.";
            $message_type = "success";
            $reset_link = "reset_password.php?token=" . $token;
        } else {
            $message = "Something went wrong. Please try again.";
            $message_type = "error";
        }
    } else {
        $message = "No account found with that email address.";
        $message_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - cineMA</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <a href="index.php" class="auth-logo">cine<span>MA</span></a>
        
        <div class="auth-card">
            <div class="auth-header">
                <h2>Forgot Password</h2>
                <p>Enter your email to reset your password</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($reset_link): ?>
                <div style="background: rgba(245, 197, 24, 0.1); padding: 15px; border-radius: 8px; border: 1px solid var(--accent); margin-bottom: 20px;">
                    <p style="font-size: 0.85rem; color: #ccc; margin-bottom: 10px;">Simulated Email sent to: <strong><?php echo htmlspecialchars($email); ?></strong></p>
                    <p style="font-size: 0.8rem; margin-bottom: 10px; color: var(--accent);">Click the link below to reset (This simulates the email link):</p>
                    <a href="<?php echo $reset_link; ?>" class="btn-auth" style="text-decoration: none; text-align: center; display: block;">Reset Password Now</a>
                </div>
            <?php else: ?>
                <form action="forgot_password.php" method="POST">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-input" placeholder="Enter your registered email" required>
                        <i class="fas fa-envelope form-icon"></i>
                    </div>

                    <button type="submit" class="btn-auth">Request Reset Link</button>
                </form>
            <?php endif; ?>

            <div class="auth-footer">
                Remembered your password? <a href="login.php">Log In</a>
            </div>
        </div>
    </div>
</body>
</html>
