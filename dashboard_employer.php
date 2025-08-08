<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'employer') {
  echo "<script>window.location.href='login.php';</script>"; exit;
}
$conn = getDBConnection();
$employer_id = $_SESSION['user']['id'];
$jobs = $conn->query("SELECT * FROM jobs WHERE employer_id=$employer_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Dashboard - Hiring.Cafe</title>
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
                <i class="fas fa-briefcase"></i> Employer Dashboard
            </h1>
            <p class="dashboard-subtitle">
                Manage your job postings and review applications.
            </p>
            <a href="post_job.php" class="btn btn-primary" style="margin-top: 20px;">
                <i class="fas fa-plus"></i> Post New Job
            </a>
        </div>

        <!-- Job Listings Section -->
        <div class="card fade-in">
            <h2 style="margin-bottom: 20px; color: #333;">
                <i class="fas fa-list"></i> Your Job Listings
            </h2>
            
            <?php if ($jobs->num_rows == 0): ?>
                <div style="text-align: center; padding: 40px;">
                    <i class="fas fa-briefcase" style="font-size: 4rem; color: #667eea; margin-bottom: 20px;"></i>
                    <h3 style="color: #333; margin-bottom: 10px;">No Jobs Posted Yet</h3>
                    <p style="color: #666; margin-bottom: 20px;">Start by posting your first job to attract candidates.</p>
                    <a href="post_job.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Post Your First Job
                    </a>
                </div>
            <?php else: ?>
                <?php while($job = $jobs->fetch_assoc()): ?>
                    <div class="job-card">
                        <div class="job-header">
                            <h3 class="job-title"><?= htmlspecialchars($job['title']) ?></h3>
                            <p class="job-company">
                                <i class="fas fa-building"></i> <?= htmlspecialchars($job['company']) ?>
                            </p>
                        </div>
                        
                        <div class="job-description">
                            <?= nl2br(htmlspecialchars($job['description'])) ?>
                        </div>
                        
                        <div class="applications-section" style="margin-top: 20px; padding: 20px; background: rgba(102, 126, 234, 0.1); border-radius: 15px;">
                            <h4 style="color: #333; margin-bottom: 15px;">
                                <i class="fas fa-users"></i> Applications (<?php
                                $job_id = $job['id'];
                                $app_count = $conn->query("SELECT COUNT(*) as count FROM applications WHERE job_id=$job_id")->fetch_assoc()['count'];
                                echo $app_count;
                                ?>)
                            </h4>
                            
                            <?php
                            $apps = $conn->query("SELECT a.*, u.email, a.status FROM applications a JOIN users u ON a.user_id=u.id WHERE a.job_id=$job_id ORDER BY a.applied_at DESC");
                            if ($apps->num_rows == 0): ?>
                                <div style="text-align: center; padding: 20px; color: #666;">
                                    <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                    <p>No applications yet. Share your job posting to attract candidates!</p>
                                </div>
                            <?php else: ?>
                                <?php while($a = $apps->fetch_assoc()): ?>
                                    <div style="background: white; padding: 15px; margin: 10px 0; border-radius: 10px; border-left: 4px solid #667eea;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                                            <div>
                                                <p style="margin: 0; font-weight: 600; color: #333;">
                                                    <i class="fas fa-user"></i> <?= htmlspecialchars($a['email']) ?>
                                                </p>
                                                <p style="margin: 5px 0 0 0; color: #666; font-size: 0.9rem;">
                                                    <i class="fas fa-calendar"></i> Applied: <?= date('M d, Y', strtotime($a['applied_at'])) ?>
                                                </p>
                                            </div>
                                            <div style="display: flex; gap: 10px; align-items: center;">
                                                <span class="status-badge status-<?= $a['status'] ?>">
                                                    <?= ucfirst($a['status']) ?>
                                                </span>
                                                <?php if ($a['resume']): ?>
                                                    <a href="<?= $a['resume'] ?>" target="_blank" class="btn btn-secondary" style="padding: 8px 15px; font-size: 0.9rem;">
                                                        <i class="fas fa-file-pdf"></i> View Resume
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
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
</body>
</html>
