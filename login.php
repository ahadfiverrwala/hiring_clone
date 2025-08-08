<?php
session_start();
require_once 'config.php';
$conn = getDBConnection();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];
  $q = $conn->query("SELECT * FROM users WHERE email='$email'");
  if ($q->num_rows > 0) {
    $user = $q->fetch_assoc();
    if (password_verify($password, $user['password'])) {
      $_SESSION['user'] = $user;
      $role = $user['role'];
      if ($role == 'candidate') {
        echo "<script>window.location.href='dashboard_candidate.php';</script>";
      } else {
        echo "<script>window.location.href='dashboard_employer.php';</script>";
      }
    } else {
      echo "<script>alert('Wrong password');</script>";
    }
  } else {
    echo "<script>alert('User not found');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hiring.Cafe</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <a href="index.php" class="logo">
                <i class="fas fa-coffee logo-icon"></i>
                Hiring.Cafe
            </a>
            <nav class="nav-links">
                <a href="index.php" class="nav-link">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="signup.php" class="nav-link">
                    <i class="fas fa-user-plus"></i> Sign Up
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <div class="form-container fade-in">
            <h1 class="form-title">
                <i class="fas fa-sign-in-alt"></i> Welcome Back
            </h1>
            
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i> Email Address
                    </label>
                    <input type="email" name="email" class="form-input" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i> Password
                    </label>
                    <input type="password" name="password" class="form-input" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e1e5e9;">
                <p style="color: #666; margin-bottom: 15px;">
                    Don't have an account?
                </p>
                <a href="signup.php" class="btn btn-secondary">
                    <i class="fas fa-user-plus"></i> Create Account
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer style="text-align: center; padding: 40px 20px; color: white; margin-top: 60px;">
        <p>&copy; 2024 Hiring.Cafe - Your Gateway to Amazing Opportunities</p>
    </footer>
</body>
</html>
