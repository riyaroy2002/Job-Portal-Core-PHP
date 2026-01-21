<?php
session_start();
require '../config/config.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    // Validation
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email is already registered!";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert new admin
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
            if ($stmt->execute([$username, $email, $hashedPassword])) {
                $success = "Admin registered successfully! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="./assets/icons/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="./assets/css/w3pro-4.13.css">
    <link rel="stylesheet" href="./assets/css/w3-theme.css">
    <link rel="stylesheet" href="./assets/css/admin-styles.css">
    <link rel="stylesheet" href="./assets/css/scrollbar.css">
</head>
<body class="w3-light-grey">
    <div class="w3-main" style="margin-top:54px">
        <div style="padding:16px 32px">
            <div class="w3-padding-32">
                <div class="w3-auto" style="width:380px">
                    <form method="POST" class="w3-white w3-round w3-margin-bottom w3-border">
                        <div class="w3-padding-large">
                            <div class="w3-center w3-padding-16">
                                <img src="./assets/admin-logo.png" alt="admin logo" class="w3-image">
                                <p>Admin Registration</p>
                            </div>
                            <?php if (!empty($error)): ?>
                                <div class="w3-panel w3-red w3-padding"><?= htmlspecialchars($error) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($success)): ?>
                                <div class="w3-panel w3-green w3-padding"><?= htmlspecialchars($success) ?></div>
                            <?php endif; ?>
                            <div class="w3-margin-bottom">
                                <input type="text" name="username" class="w3-input w3-round w3-border" placeholder="Enter Username" required>
                            </div>
                            <div class="w3-margin-bottom">
                                <input type="email" name="email" class="w3-input w3-round w3-border" placeholder="Enter Email" required>
                            </div>
                            <div class="w3-margin-bottom">
                                <input type="password" name="password" class="w3-input w3-round w3-border" placeholder="Enter Password" required>
                            </div>
                            <div class="w3-margin-bottom">
                                <input type="password" name="confirm_password" class="w3-input w3-round w3-border" placeholder="Confirm Password" required>
                            </div>
                            <button type="submit" class="w3-button w3-round w3-margin-bottom w3-primary w3-block">Register</button>
                            <a href="login.php" class="w3-button w3-round w3-margin-bottom w3-block w3-border">Already have an account? Sign In</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
