<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'employer') {
  echo "<script>window.location.href='login.php';</script>"; exit;
}
$conn = getDBConnection();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $title = $_POST['title'];
  $company = $_POST['company'];
  $description = $_POST['description'];
  $employer_id = $_SESSION['user']['id'];
  $conn->query("INSERT INTO jobs (title, company, description, employer_id) VALUES ('$title', '$company', '$description', $employer_id)");
  echo "<script>alert('Job posted successfully!'); window.location.href='dashboard_employer.php';</script>"; exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job - Hiring.Cafe</title>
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
                <a href="dashboard_employer.php" class="nav-link">
                    <i class="fas fa-briefcase"></i> Dashboard
                </a>
                <span style="color: #667eea; font-weight: 600;">
                    <i class="fas fa-user"></i> <?= $_SESSION['user']['email'] ?>
                </span>
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <div class="form-container fade-in" style="max-width: 600px;">
            <h1 class="form-title">
                <i class="fas fa-plus-circle"></i> Post a New Job
            </h1>
            
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-briefcase"></i> Job Title
                    </label>
                    <input type="text" name="title" class="form-input" placeholder="e.g., Senior Software Developer" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-building"></i> Company Name
                    </label>
                    <input type="text" name="company" class="form-input" placeholder="e.g., Tech Corp Inc." required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-file-alt"></i> Job Description
                    </label>
                    <textarea name="description" class="form-input" rows="8" placeholder="Describe the role, requirements, responsibilities, and benefits..." required></textarea>
                </div>
                
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <a href="dashboard_employer.php" class="btn btn-secondary" style="flex: 1;">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        <i class="fas fa-paper-plane"></i> Post Job
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer style="text-align: center; padding: 40px 20px; color: white; margin-top: 60px;">
        <p>&copy; 2024 Hiring.Cafe - Your Gateway to Amazing Opportunities</p>
    </footer>
</body>
</html>
