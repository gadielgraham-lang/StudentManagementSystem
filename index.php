<?php
session_start();
require_once 'includes/Student.php';
$studentModel = new Student();
$totalStudents = $studentModel->getTotalCount();
$activeStudents = $studentModel->getTotalCount('', 'active');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMS Tanzania | Student Information Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-layout">
    <div class="dashboard-container">
        <!-- LEFT SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <span class="logo-icon">🎓</span>
                    <span class="logo-text">SIMS Tanzania</span>
                </div>
                <p class="logo-subtitle">Student Management</p>
            </div>
            
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item active">
                    <span class="nav-icon">🏠</span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="register.php" class="nav-item">
                    <span class="nav-icon">📝</span>
                    <span class="nav-text">Register Student</span>
                </a>
                <a href="display.php" class="nav-item">
                    <span class="nav-icon">📋</span>
                    <span class="nav-text">All Students</span>
                </a>
                <a href="search.php" class="nav-item">
                    <span class="nav-icon">🔍</span>
                    <span class="nav-text">Search Student</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <span class="user-icon">👨‍💻</span>
                    <div>
                        <div class="user-name">Admin User</div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
                <div class="school-badge">
                    <span>🏫 Tanzania Schools</span>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <header class="content-header">
                <div class="header-title">
                    <h1>Dashboard</h1>
                    <p>Welcome back! Here's what's happening with your students today.</p>
                </div>
                <div class="header-actions">
                    <div class="date-display">
                        <?php echo date('l, F j, Y'); ?>
                    </div>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👨‍🎓</div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo number_format($totalStudents); ?></div>
                        <div class="stat-label">Total Students</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <div class="stat-number"><?php echo number_format($activeStudents); ?></div>
                        <div class="stat-label">Active Students</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🏫</div>
                    <div class="stat-info">
                        <div class="stat-number">6+</div>
                        <div class="stat-label">Partner Schools</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-info">
                        <div class="stat-number">2025</div>
                        <div class="stat-label">Academic Year</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="actions-grid">
                    <a href="register.php" class="action-card">
                        <span class="action-icon">➕</span>
                        <span class="action-text">Add New Student</span>
                    </a>
                    <a href="search.php" class="action-card">
                        <span class="action-icon">🔍</span>
                        <span class="action-text">Search Records</span>
                    </a>
                    <a href="display.php" class="action-card">
                        <span class="action-icon">📊</span>
                        <span class="action-text">View All</span>
                    </a>
                </div>
            </div>

            <!-- Recent Students -->
            <div class="recent-section">
                <h2>Recently Registered Students</h2>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Registration #</th>
                                <th>Full Name</th>
                                <th>Class</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recentStudents = $studentModel->getAll(5, 0, '');
                            foreach($recentStudents as $student):
                            ?>
                            <tr>
                                <td><?php echo $student['registration_number']; ?></td>
                                <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                <td><?php echo $student['class']; ?></td>
                                <td><span class="badge badge-<?php echo $student['status']; ?>"><?php echo $student['status']; ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>