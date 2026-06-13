<?php
session_start();
require_once 'includes/Student.php';
require_once 'includes/Validation.php';

$studentModel = new Student();
$schools = $studentModel->getAllSchools();
$message = '';
$messageType = '';
$generatedRegNumber = Student::generateRegNumber('primary');
$ageWarning = '';

// Process date of birth from dropdowns
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Combine the three dropdowns into a single date
    $year = $_POST['year'] ?? '';
    $month = $_POST['month'] ?? '';
    $day = $_POST['day'] ?? '';
    
    if ($year && $month && $day) {
        $date_of_birth = $year . '-' . $month . '-' . $day;
        
        // Calculate age automatically
        $dob = new DateTime($date_of_birth);
        $today = new DateTime();
        $age = $today->diff($dob)->y;
        
        // Age validation
        if ($age < 5) {
            $message = "⚠️ Student is only $age years old. Minimum age is 5 years.";
            $messageType = "warning";
        } elseif ($age > 25) {
            $message = "⚠️ Student is $age years old. Maximum age is 25 years.";
            $messageType = "warning";
        }
    } else {
        $date_of_birth = null;
        $message = "Please complete all date of birth fields.";
        $messageType = "error";
    }
    
    $validator = new Validation();
    
    $validationRules = [
        'full_name' => 'required|min:3|max:100',
        'gender' => 'required',
        'class' => 'required',
        'parent_phone' => 'required|min:10|max:15'
    ];
    
    if ($validator->validate($_POST, $validationRules) && $date_of_birth) {
        $studentData = [
            'registration_number' => $_POST['registration_number'],
            'full_name' => htmlspecialchars($_POST['full_name']),
            'date_of_birth' => $date_of_birth,
            'gender' => $_POST['gender'],
            'class' => $_POST['class'],
            'stream' => $_POST['stream'] ?? '',
            'school_id' => $_POST['school_id'],
            'parent_name' => htmlspecialchars($_POST['parent_name'] ?? ''),
            'parent_phone' => $_POST['parent_phone'],
            'parent_email' => filter_var($_POST['parent_email'] ?? '', FILTER_SANITIZE_EMAIL),
            'address' => htmlspecialchars($_POST['address'] ?? ''),
            'status' => 'active'
        ];
        
        if ($studentModel->create($studentData)) {
            $message = "✅ Student registered successfully! Registration Number: " . $studentData['registration_number'];
            $messageType = "success";
            $generatedRegNumber = Student::generateRegNumber('primary');
        } else {
            $message = "❌ Registration failed. Please try again.";
            $messageType = "error";
        }
    } elseif (!$date_of_birth) {
        // Message already set above
    } else {
        $message = implode("<br>", $validator->getErrors());
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Student | SIMS Tanzania</title>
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
                <a href="index.php" class="nav-item">
                    <span class="nav-icon">🏠</span>
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="register.php" class="nav-item active">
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
                        <div class="user-role">School Administrator</div>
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
                    <h1>📝 Register Student</h1>
                    <p>Add a new student to the database</p>
                </div>
                <div class="date-display">
                    <?php echo date('l, F j, Y'); ?>
                </div>
            </header>

            <div class="form-card">
                <?php if($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" id="registrationForm">
                    <!-- Registration Number (Auto-generated) -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>🎫 Registration Number (Auto-generated)</label>
                            <input type="text" name="registration_number" 
                                   value="<?php echo $generatedRegNumber; ?>" 
                                   readonly class="readonly-field">
                            <small class="help-text">Format: TZ/PS/2025/XXXXX (Primary) or TZ/SS/2025/XXXXX (Secondary)</small>
                        </div>
                        
                        <div class="form-group">
                            <label>🏫 School *</label>
                            <select name="school_id" required>
                                <option value="">Select School</option>
                                <?php foreach($schools as $school): ?>
                                    <option value="<?php echo $school['id']; ?>">
                                        <?php echo htmlspecialchars($school['school_name']); ?> 
                                        (<?php echo $school['district']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Full Name -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>👤 Full Name *</label>
                            <input type="text" name="full_name" required 
                                   placeholder="e.g., John Michael Mbowe">
                            <small class="help-text">Enter student's full name (minimum 3 characters)</small>
                        </div>
                        
                        <div class="form-group">
                            <label>⚥ Gender *</label>
                            <select name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">👨 Male</option>
                                <option value="Female">👩 Female</option>
                            </select>
                        </div>
                    </div>

                    <!-- DATE OF BIRTH - BEST DROPDOWN SOLUTION (Year 2001 pre-selected) -->
                    <div class="form-group">
                        <label>📅 Date of Birth *</label>
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            
                            <!-- DAY (1-31) -->
                            <select name="day" id="dob_day" required style="flex: 1; min-width: 80px; padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #e5e7eb;">
                                <option value="">Day</option>
                                <?php for($d = 1; $d <= 31; $d++): ?>
                                    <option value="<?php echo str_pad($d, 2, '0', STR_PAD_LEFT); ?>"><?php echo $d; ?></option>
                                <?php endfor; ?>
                            </select>
                            
                            <!-- MONTH (Jan-Dec) -->
                            <select name="month" id="dob_month" required style="flex: 1.5; min-width: 110px; padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #e5e7eb;">
                                <option value="">Month</option>
                                <option value="01">January</option>
                                <option value="02">February</option>
                                <option value="03">March</option>
                                <option value="04">April</option>
                                <option value="05">May</option>
                                <option value="06">June</option>
                                <option value="07">July</option>
                                <option value="08">August</option>
                                <option value="09">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                            
                            <!-- YEAR (2001 appears first without scrolling! ⭐) -->
                            <select name="year" id="dob_year" required style="flex: 1; min-width: 90px; padding: 0.75rem; border-radius: 0.5rem; border: 2px solid #e5e7eb;">
                                <option value="">Year</option>
                                <?php 
                                $currentYear = date('Y');
                                // Show years from current year down to 1950
                                // 2001 is pre-selected and visible without scrolling!
                                for($year = $currentYear; $year >= 1950; $year--): 
                                ?>
                                    <option value="<?php echo $year; ?>" <?php echo ($year == 2001) ? 'selected' : ''; ?>>
                                        <?php echo $year; ?>
                                        <?php if($year == 2001): ?> ⭐ (Common)<?php endif; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <small class="help-text" style="display: block; margin-top: 0.5rem;">
                            💡 <strong>Tip:</strong> Students must be between 5-25 years old. Year 2001 is pre-selected (24 years old in 2025).
                        </small>
                        <div id="ageDisplay" style="margin-top: 0.5rem; font-size: 0.875rem;"></div>
                    </div>

                    <!-- Class and Stream -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>📚 Class *</label>
                            <select name="class" required>
                                <option value="">Select Class</option>
                                <optgroup label="📖 Primary School (Standards 1-7)">
                                    <option>Standard 1</option>
                                    <option>Standard 2</option>
                                    <option>Standard 3</option>
                                    <option>Standard 4</option>
                                    <option>Standard 5</option>
                                    <option>Standard 6</option>
                                    <option>Standard 7</option>
                                </optgroup>
                                <optgroup label="🎓 Secondary School (Forms 1-6)">
                                    <option>Form 1</option>
                                    <option>Form 2</option>
                                    <option>Form 3</option>
                                    <option>Form 4</option>
                                    <option>Form 5</option>
                                    <option>Form 6</option>
                                </optgroup>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>📌 Stream/Division</label>
                            <input type="text" name="stream" placeholder="e.g., Science, Arts, East, West">
                            <small class="help-text">Optional - specify stream if applicable</small>
                        </div>
                    </div>

                    <!-- Parent Information -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>👪 Parent/Guardian Name</label>
                            <input type="text" name="parent_name" placeholder="Full name of parent/guardian">
                        </div>
                        
                        <div class="form-group">
                            <label>📞 Parent Phone *</label>
                            <input type="tel" name="parent_phone" required 
                                   placeholder="e.g., 0712345678">
                            <small class="help-text">Tanzanian format: 0712345678 or +255712345678</small>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>✉️ Parent Email</label>
                            <input type="email" name="parent_email" placeholder="parent@example.com">
                            <small class="help-text">Optional - for notifications</small>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="form-group">
                        <label>🏠 Home Address</label>
                        <textarea name="address" rows="3" placeholder="Village, Ward, District, Region"></textarea>
                        <small class="help-text">Full address for communication</small>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary">✅ Register Student</button>
                </form>
            </div>
        </main>
    </div>

    <script src="assets/js/main.js"></script>
    
    <!-- Age Calculator Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const daySelect = document.getElementById('dob_day');
        const monthSelect = document.getElementById('dob_month');
        const yearSelect = document.getElementById('dob_year');
        const ageDisplay = document.getElementById('ageDisplay');
        
        function calculateAge() {
            const day = daySelect.value;
            const month = monthSelect.value;
            const year = yearSelect.value;
            
            if (day && month && year) {
                const birthDate = new Date(year, month - 1, day);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();
                
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                
                let ageHtml = '';
                if (age < 5) {
                    ageHtml = `<span style="color: #ef4444;">⚠️ Age: ${age} years - Too young (minimum 5 years required)</span>`;
                } else if (age > 25) {
                    ageHtml = `<span style="color: #ef4444;">⚠️ Age: ${age} years - Too old (maximum 25 years allowed)</span>`;
                } else {
                    ageHtml = `<span style="color: #10b981;">✅ Age: ${age} years - Valid age range</span>`;
                }
                
                ageDisplay.innerHTML = ageHtml;
            } else {
                ageDisplay.innerHTML = '';
            }
        }
        
        if (daySelect && monthSelect && yearSelect) {
            daySelect.addEventListener('change', calculateAge);
            monthSelect.addEventListener('change', calculateAge);
            yearSelect.addEventListener('change', calculateAge);
            
            // Calculate on page load if values exist
            if (daySelect.value && monthSelect.value && yearSelect.value) {
                calculateAge();
            }
        }
    });
    </script>
</body>
</html>