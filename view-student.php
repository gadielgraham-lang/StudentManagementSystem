<?php
session_start();
require_once 'includes/Student.php';

$studentModel = new Student();
$student = null;
$error = null;

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    $student = $studentModel->findById($id);
    if (!$student) $error = "Student not found!";
} else {
    $error = "No student ID provided!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student | SIMS Tanzania</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-layout">
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header"><div class="logo"><span class="logo-icon">🎓</span><span class="logo-text">SIMS Tanzania</span></div><p class="logo-subtitle">Student Management</p></div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item"><span class="nav-icon">🏠</span><span class="nav-text">Dashboard</span></a>
                <a href="register.php" class="nav-item"><span class="nav-icon">📝</span><span class="nav-text">Register Student</span></a>
                <a href="display.php" class="nav-item"><span class="nav-icon">📋</span><span class="nav-text">All Students</span></a>
                <a href="search.php" class="nav-item"><span class="nav-icon">🔍</span><span class="nav-text">Search Student</span></a>
            </nav>
            <div class="sidebar-footer">
                <div class="user-info"><span class="user-icon">👨‍💻</span><div><div class="user-name">Admin User</div><div class="user-role">School Administrator</div></div></div>
                <div class="school-badge"><span>🏫 Tanzania Schools</span></div>
            </div>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <div class="header-title"><h1>👨‍🎓 Student Details</h1><p>View complete student information</p></div>
                <div class="date-display"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <div class="form-card">
                <?php if($error): ?>
                    <div class="alert alert-error">❌ <?php echo $error; ?><br><br><a href="display.php" class="btn btn-primary">← Back to Records</a></div>
                <?php elseif($student): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;"><a href="display.php" class="btn btn-secondary">← Back to Records</a></div>
                    <div class="profile-card">
                        <div class="profile-header"><h3><?php echo htmlspecialchars($student['full_name']); ?></h3><p><strong>Registration Number:</strong> <?php echo $student['registration_number']; ?></p></div>
                        <div class="profile-details">
                            <div class="detail-row"><span class="label">📅 Date of Birth:</span><span class="value"><?php echo date('F j, Y', strtotime($student['date_of_birth'])); ?></span></div>
                            <div class="detail-row"><span class="label">⚥ Gender:</span><span class="value"><?php echo $student['gender']; ?></span></div>
                            <div class="detail-row"><span class="label">📚 Class:</span><span class="value"><?php echo $student['class'] . ($student['stream'] ? ' - ' . $student['stream'] : ''); ?></span></div>
                            <div class="detail-row"><span class="label">🏫 School:</span><span class="value"><?php echo htmlspecialchars($student['school_name'] ?? 'Not Assigned'); ?></span></div>
                            <div class="detail-row"><span class="label">👪 Parent:</span><span class="value"><?php echo htmlspecialchars($student['parent_name'] ?? 'N/A'); ?></span></div>
                            <div class="detail-row"><span class="label">📞 Parent Phone:</span><span class="value"><?php echo $student['parent_phone']; ?></span></div>
                            <div class="detail-row"><span class="label">✉️ Parent Email:</span><span class="value"><?php echo $student['parent_email'] ?: 'N/A'; ?></span></div>
                            <div class="detail-row"><span class="label">🏠 Address:</span><span class="value"><?php echo nl2br(htmlspecialchars($student['address'] ?? 'N/A')); ?></span></div>
                            <div class="detail-row"><span class="label">📅 Admission Date:</span><span class="value"><?php echo date('F j, Y', strtotime($student['admission_date'])); ?></span></div>
                            <div class="detail-row"><span class="label">📊 Status:</span><span class="value"><span class="badge badge-<?php echo $student['status']; ?>"><?php echo ucfirst($student['status']); ?></span></span></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>