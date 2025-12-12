<?php
session_start();
require 'database.php';

if (isset($_POST['reset-password-submit'])) {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        $_SESSION['message'] = "Passwords do not match.";
        $_SESSION['message_type'] = 'error';
        header("Location: reset-password.php?token=" . $token);
        exit();
    }
    
    // Get token data
    $sql = "SELECT * FROM password_reset WHERE token = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$token]);
    $resetRequest = $stmt->fetch();
    
    if (!$resetRequest) {
        $_SESSION['message'] = "Invalid reset token.";
        $_SESSION['message_type'] = 'error';
        header("Location: forgotpassword.php");
        exit();
    }
    
    // Check expiration using PHP time
    $current_time = time();
    $expires_time = strtotime($resetRequest['expires']);
    
    if ($current_time > $expires_time) {
        $_SESSION['message'] = "This reset link has expired. Please request a new one.";
        $_SESSION['message_type'] = 'error';
        header("Location: forgotpassword.php");
        exit();
    }
    
    $email = $resetRequest['email'];
    
    // Update password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password = ? WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$hashedPassword, $email]);
    
    // Delete used token
    $sql = "DELETE FROM password_reset WHERE token = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$token]);
    
    $_SESSION['message'] = "Password reset successfully! You can now login with your new password.";
    $_SESSION['message_type'] = 'success';
    header("Location: login.php");
    exit();
    
} else {
    header("Location: forgotpassword.php");
    exit();
}
?>