<?php
session_start();
require_once 'includes/Student.php';

$studentModel = new Student();
$searchResult = null;
$regNumber = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reg_number'])) {
    $regNumber = strtoupper(trim($_POST['reg_number']));
    $searchResult = $studentModel->findByRegNumber($regNumber);
    if (!$searchResult) {
        $error = "No student found with registration number: " . htmlspecialchars($regNumber);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Student | SIMS Tanzania</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-layout">
    <div class="dashboard-container">
        <!-- LEFT SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo"><span class="logo-icon">🎓</span><span class="logo-text">SIMS Tanzania</span></div>
                <p class="logo-subtitle">Student Management</p>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item"><span class="nav-icon">🏠</span><span class="nav-text">Dashboard</span></a>
                <a href="register.php" class="nav-item"><span class="nav-icon">📝</span><span class="nav-text">Register Student</span></a>
                <a href="display.php" class="nav-item"><span class="nav-icon">📋</span><span class="nav-text">All Students</span></a>
                <a href="search.php" class="nav-item active"><span class="nav-icon">🔍</span><span class="nav-text">Search Student</span></a>
            </nav>
            <div class="sidebar-footer">
                <div class="user-info"><span class="user-icon">👨‍💻</span><div><div class="user-name">Admin User</div><div class="user-role">School Administrator</div></div></div>
                <div class="school-badge"><span>🏫 Tanzania Schools</span></div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <header class="content-header">
                <div class="header-title"><h1>🔍 Search Student</h1><p>Find a student by registration number</p></div>
                <div class="date-display"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <div class="form-card">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="reg_number">Enter Registration Number:</label>
                        <div style="display: flex; gap: 1rem;">
                            <input type="text" id="reg_number" name="reg_number" placeholder="e.g., TZ/PS/2025/00001" value="<?php echo htmlspecialchars($regNumber); ?>" required style="flex: 1;">
                            <button type="submit" class="btn btn-primary">🔍 Search</button>
                        </div>
                        <small>Format: TZ/PS/2025/XXXXX (Primary) or TZ/SS/2025/XXXXX (Secondary)</small>
                    </div>
                </form>

                <?php if($error): ?>
                    <div class="alert alert-error">❌ <?php echo $error; ?></div>
                <?php endif; ?>

                <?php if($searchResult): ?>
                    <div class="student-profile">
                        <h2>✅ Student Found</h2>
                        <div class="profile-card">
                            <div class="profile-header"><h3><?php echo htmlspecialchars($searchResult['full_name']); ?></h3><p><strong>Reg Number:</strong> <?php echo $searchResult['registration_number']; ?></p></div>
                            <div class="profile-details">
                                <div class="detail-row"><span class="label">📅 Date of Birth:</span><span class="value"><?php echo date('F j, Y', strtotime($searchResult['date_of_birth'])); ?></span></div>
                                <div class="detail-row"><span class="label">⚥ Gender:</span><span class="value"><?php echo $searchResult['gender']; ?></span></div>
                                <div class="detail-row"><span class="label">📚 Class:</span><span class="value"><?php echo $searchResult['class'] . ($searchResult['stream'] ? ' - ' . $searchResult['stream'] : ''); ?></span></div>
                                <div class="detail-row"><span class="label">🏫 School:</span><span class="value"><?php echo htmlspecialchars($searchResult['school_name'] ?? 'Not Assigned'); ?></span></div>
                                <div class="detail-row"><span class="label">👪 Parent:</span><span class="value"><?php echo htmlspecialchars($searchResult['parent_name'] ?? 'N/A'); ?></span></div>
                                <div class="detail-row"><span class="label">📞 Parent Phone:</span><span class="value"><?php echo $searchResult['parent_phone']; ?></span></div>
                                <div class="detail-row"><span class="label">📊 Status:</span><span class="value"><span class="badge badge-<?php echo $searchResult['status']; ?>"><?php echo ucfirst($searchResult['status']); ?></span></span></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Info Card -->
                <div class="info-card" style="margin-top: 2rem;">
                    <div class="info-card-header"><span class="info-icon">📌</span><h3>Registration Number Guide</h3></div>
                    <div class="info-card-body">
                        <div class="format-examples" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                            <div class="format-badge primary"><span class="format-type">Primary School</span><code class="format-code">TZ/PS/2025/XXXXX</code></div>
                            <div class="format-badge secondary"><span class="format-type">Secondary School</span><code class="format-code">TZ/SS/2025/XXXXX</code></div>
                        </div>
                        <div class="info-section highlight" style="margin-top: 1rem;">
                            <ul class="info-list">
                                <li>✓ Registration number is <strong>case-insensitive</strong></li>
                                <li>✓ Example: <code>TZ/PS/2025/00001</code></li>
                                <li>✓ Contact school administrator if you don't have the registration number</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>