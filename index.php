<?php
session_start();
require_once 'config.php';
$conn = getDBConnection();

// Handle job application
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['apply_job'])) {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'candidate') {
        echo "<script>alert('Please login as a candidate to apply for jobs'); window.location.href='login.php';</script>";
        exit;
    }
    
    $job_id = $_POST['job_id'];
    $user_id = $_SESSION['user']['id'];
    
    // Check if already applied
    $already_applied = $conn->query("SELECT * FROM applications WHERE user_id=$user_id AND job_id=$job_id");
    if ($already_applied->num_rows > 0) {
        echo "<script>alert('You have already applied for this job!');</script>";
    } else {
        // Get candidate's resume
        $resume_q = $conn->query("SELECT resume FROM candidates WHERE user_id=$user_id");
        $resume_data = $resume_q->fetch_assoc();
        $resume = $resume_data ? $resume_data['resume'] : '';
        
        // Insert application
        $conn->query("INSERT INTO applications (user_id, job_id, resume) VALUES ($user_id, $job_id, '$resume')");
        echo "<script>alert('Application submitted successfully!');</script>";
    }
}

$filter = isset($_GET['type']) ? $_GET['type'] : '';
$query = "SELECT * FROM jobs";
if ($filter) $query .= " WHERE type='$filter'";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hiring.Cafe - Find Your Dream Job</title>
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
                <?php if (isset($_SESSION['user'])): ?>
                    <span style="color: #667eea; font-weight: 600;">
                        <i class="fas fa-user"></i> <?= $_SESSION['user']['email'] ?>
                    </span>
                    <?php if ($_SESSION['user']['role'] == 'candidate'): ?>
                        <a href="dashboard_candidate.php" class="nav-link">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    <?php else: ?>
                        <a href="dashboard_employer.php" class="nav-link">
                            <i class="fas fa-briefcase"></i> Dashboard
                        </a>
                    <?php endif; ?>
                    <a href="logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="nav-link">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="signup.php" class="nav-link">
                        <i class="fas fa-user-plus"></i> Sign Up
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <!-- Hero Section -->
        <div class="card fade-in" style="text-align: center; margin-top: 40px;">
            <h1 style="font-size: 3rem; margin-bottom: 20px; background: linear-gradient(135deg, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                Find Your Dream Job
            </h1>
            <p style="font-size: 1.2rem; color: #666; margin-bottom: 30px;">
                Discover amazing opportunities from top companies worldwide
            </p>
        </div>

        <!-- Filter Section -->
        <div class="filter-container fade-in">
            <h3 style="color: white; margin-bottom: 20px; font-size: 1.3rem;">
                <i class="fas fa-filter"></i> Filter Jobs
            </h3>
            <button class="filter-btn <?= !$filter ? 'active' : '' ?>" onclick="filterJobs('')">
                <i class="fas fa-globe"></i> All Jobs
            </button>
            <button class="filter-btn <?= $filter == 'Remote' ? 'active' : '' ?>" onclick="filterJobs('Remote')">
                <i class="fas fa-home"></i> Remote
            </button>
            <button class="filter-btn <?= $filter == 'Part-Time' ? 'active' : '' ?>" onclick="filterJobs('Part-Time')">
                <i class="fas fa-clock"></i> Part-Time
            </button>
            <button class="filter-btn <?= $filter == 'Full-Time' ? 'active' : '' ?>" onclick="filterJobs('Full-Time')">
                <i class="fas fa-briefcase"></i> Full-Time
            </button>
        </div>

        <!-- Jobs Section -->
        <div class="jobs-container">
            <?php if ($result->num_rows == 0): ?>
                <div class="card fade-in" style="text-align: center;">
                    <i class="fas fa-search" style="font-size: 4rem; color: #667eea; margin-bottom: 20px;"></i>
                    <h2 style="color: #333; margin-bottom: 10px;">No Jobs Found</h2>
                    <p style="color: #666;">Try adjusting your filters or check back later for new opportunities.</p>
                </div>
            <?php else: ?>
                <?php while($job = $result->fetch_assoc()): ?>
                    <div class="job-card fade-in">
                        <div class="job-header">
                            <h2 class="job-title"><?= htmlspecialchars($job['title']) ?></h2>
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
                            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'candidate'): ?>
                                <?php
                                // Check if user has already applied for this job
                                $user_id = $_SESSION['user']['id'];
                                $job_id = $job['id'];
                                $applied_check = $conn->query("SELECT * FROM applications WHERE user_id=$user_id AND job_id=$job_id");
                                $has_applied = $applied_check->num_rows > 0;
                                ?>
                                
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                                    <?php if ($has_applied): ?>
                                        <button type="button" class="btn btn-success" disabled>
                                            <i class="fas fa-check"></i> Already Applied
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" name="apply_job" class="btn btn-primary">
                                            <i class="fas fa-paper-plane"></i> Apply Now
                                        </button>
                                    <?php endif; ?>
                                </form>
                            <?php elseif (!isset($_SESSION['user'])): ?>
                                <a href="login.php" class="btn btn-primary">
                                    <i class="fas fa-sign-in-alt"></i> Login to Apply
                                </a>
                            <?php endif; ?>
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

    <script>
        function filterJobs(type) {
            window.location.href = 'index.php?type=' + type;
        }
        
        // Add smooth scrolling
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation to cards
            const cards = document.querySelectorAll('.fade-in');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });
            
            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease';
                observer.observe(card);
            });
        });
    </script>
</body>
</html>
