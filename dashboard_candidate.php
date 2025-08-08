<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'candidate') {
  echo "<script>window.location.href='login.php';</script>"; exit;
}
$conn = getDBConnection();
$user_id = $_SESSION['user']['id'];
$resume_q = $conn->query("SELECT resume FROM candidates WHERE user_id=$user_id");
$resume_data = $resume_q->fetch_assoc();
$resume = $resume_data ? $resume_data['resume'] : '';
$jobs = $conn->query("SELECT * FROM jobs");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Dashboard - Hiring.Cafe</title>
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
        <!-- Dashboard Header -->
        <div class="dashboard-header fade-in">
            <h1 class="dashboard-title">
                <i class="fas fa-tachometer-alt"></i> Candidate Dashboard
            </h1>
            <p class="dashboard-subtitle">
                Welcome back! Manage your job applications and profile.
            </p>
        </div>

        <!-- Resume Upload Section -->
        <div class="card fade-in">
            <h2 style="margin-bottom: 20px; color: #333;">
                <i class="fas fa-file-upload"></i> Resume Management
            </h2>
            
            <?php if ($resume): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> 
                    Resume uploaded successfully! 
                    <a href="<?= $resume ?>" target="_blank" style="color: inherit; text-decoration: underline;">
                        View Resume
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    No resume uploaded yet. Please upload your resume to apply for jobs.
                </div>
            <?php endif; ?>
            
            <form action="upload_resume.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-file-pdf"></i> Upload Resume (PDF, DOC, DOCX)
                    </label>
                    <div class="file-upload">
                        <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
                        <label class="file-upload-label">
                            <i class="fas fa-cloud-upload-alt"></i> Choose File
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload Resume
                </button>
            </form>
        </div>

        <!-- Available Jobs Section -->
        <div class="card fade-in">
            <h2 style="margin-bottom: 20px; color: #333;">
                <i class="fas fa-briefcase"></i> Available Jobs
            </h2>
            
            <?php if ($jobs->num_rows == 0): ?>
                <div style="text-align: center; padding: 40px;">
                    <i class="fas fa-search" style="font-size: 4rem; color: #667eea; margin-bottom: 20px;"></i>
                    <h3 style="color: #333; margin-bottom: 10px;">No Jobs Available</h3>
                    <p style="color: #666;">Check back later for new job opportunities.</p>
                </div>
            <?php else: ?>
                <?php while($job = $jobs->fetch_assoc()): ?>
                    <div class="job-card">
                        <div class="job-header">
                            <h3 class="job-title"><?= htmlspecialchars($job['title']) ?></h3>
                            <p class="job-company">
                                <i class="fas fa-building"></i> <?= htmlspecialchars($job['company']) ?>
                            </p>
                            <span class="job-type">
                                <i class="fas fa-tag"></i> <?= htmlspecialchars($job['type']) ?>
                            </span>
                        </div>
                        
                        <div class="job-description">
                            <?= nl2br(htmlspecialchars($job['description'])) ?>
                        </div>
                        
                        <div class="job-actions">
                            <form method="POST" action="apply_job.php" style="display: inline;">
                                <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> Apply Now
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer style="text-align: center; padding: 40px 20px; color: white; margin-top: 60px;">
        <p>&copy; 2024 Hiring.Cafe - Your Gateway to Amazing Opportunities</p>
    </footer>
</body>
</html>
