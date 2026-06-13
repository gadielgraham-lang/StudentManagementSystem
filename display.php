<?php
session_start();
require_once 'includes/Student.php';

$studentModel = new Student();
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$limit = 100; // Increased to get all students for real-time filtering
$offset = ($page - 1) * $limit;
$totalStudents = $studentModel->getTotalCount($search);
$totalPages = ceil($totalStudents / $limit);
$students = $studentModel->getAll(1000, 0, ''); // Get all students for real-time filtering
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records | SIMS Tanzania</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Real-time search specific styles */
        .search-container {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .search-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .search-input-wrapper input {
            flex: 1;
            padding-right: 3rem;
            font-size: 1rem;
        }
        
        .search-clear {
            position: absolute;
            right: 0.75rem;
            background: none;
            border: none;
            font-size: 1.25rem;
            cursor: pointer;
            color: #9ca3af;
            display: none;
            padding: 0.25rem;
        }
        
        .search-clear:hover {
            color: #ef4444;
        }
        
        .search-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            max-height: 250px;
            overflow-y: auto;
            z-index: 100;
            display: none;
            box-shadow: var(--shadow-lg);
        }
        
        .suggestion-item {
            padding: 0.75rem 1rem;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
            transition: background 0.2s ease;
        }
        
        .suggestion-item:hover {
            background: var(--light-bg);
        }
        
        .suggestion-reg {
            font-weight: 600;
            color: var(--primary-green);
            font-family: monospace;
        }
        
        .suggestion-name {
            font-size: 0.875rem;
            color: var(--gray-text);
            margin-left: 0.5rem;
        }
        
        .suggestion-highlight {
            background: #fef3c7;
            border-radius: 0.25rem;
            padding: 0 0.125rem;
        }
        
        .search-stats {
            font-size: 0.875rem;
            color: var(--gray-text);
            margin-top: 0.75rem;
            padding: 0.5rem;
            background: var(--light-bg);
            border-radius: 0.5rem;
        }
        
        .pattern-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            margin-left: 0.5rem;
        }
        
        .pattern-tz {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .pattern-ps {
            background: #dcfce7;
            color: #166534;
        }
        
        .pattern-ss {
            background: #fed7aa;
            color: #9a3412;
        }
        
        .no-results {
            text-align: center;
            padding: 2rem;
            color: var(--gray-text);
        }
        
        .real-time-badge {
            display: inline-block;
            background: #10b981;
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
            border-radius: 9999px;
            margin-left: 0.5rem;
            vertical-align: middle;
        }
    </style>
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
                <a href="display.php" class="nav-item active"><span class="nav-icon">📋</span><span class="nav-text">All Students</span></a>
                <a href="search.php" class="nav-item"><span class="nav-icon">🔍</span><span class="nav-text">Search Student</span></a>
            </nav>
            <div class="sidebar-footer">
                <div class="user-info"><span class="user-icon">👨‍💻</span><div><div class="user-name">Admin User</div><div class="user-role">School Administrator</div></div></div>
                <div class="school-badge"><span>🏫 Tanzania Schools</span></div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">
            <header class="content-header">
                <div class="header-title">
                    <h1>📋 Student Records <span class="real-time-badge">Real-Time Search</span></h1>
                    <p>Type in the search box - results update instantly!</p>
                </div>
                <div class="date-display"><?php echo date('l, F j, Y'); ?></div>
            </header>

            <div class="form-card">
                <!-- REAL-TIME SEARCH BAR -->
                <div class="search-container">
                    <div class="search-input-wrapper">
                        <input type="text" 
                               id="realtimeSearch" 
                               name="search"
                               placeholder="🔍 Type to search - Try 'TZ' to see all, 'TZ/PS' for Primary, 'TZ/SS' for Secondary..." 
                               autocomplete="off"
                               value="<?php echo htmlspecialchars($search); ?>">
                        <button class="search-clear" id="clearSearch" onclick="clearRealtimeSearch()">×</button>
                    </div>
                    <div class="search-suggestions" id="searchSuggestions"></div>
                    <div class="search-stats" id="searchStats">
                        💡 <strong>Smart Search:</strong> 
                        Type "TZ" → All students | 
                        "TZ/PS" → Primary only | 
                        "TZ/SS" → Secondary only | 
                        Any name → Search by name
                    </div>
                </div>

                <!-- RESULTS CONTAINER -->
                <div id="resultsContainer">
                    <div class="stats-info" id="statsInfo">
                        📊 Total Students: <?php echo number_format(count($students)); ?>
                    </div>

                    <div class="table-container">
                        <table class="data-table" id="studentTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Registration #</th>
                                    <th>Full Name</th>
                                    <th>Class</th>
                                    <th>School</th>
                                    <th>Parent Phone</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <?php $counter = 1; foreach($students as $student): ?>
                                <tr data-reg="<?php echo $student['registration_number']; ?>"
                                    data-name="<?php echo strtolower(htmlspecialchars($student['full_name'])); ?>"
                                    data-class="<?php echo $student['class']; ?>">
                                    <td><?php echo $counter++; ?></td>
                                    <td><strong><?php echo $student['registration_number']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                    <td><?php echo $student['class'] . ($student['stream'] ? ' - ' . $student['stream'] : ''); ?></td>
                                    <td><?php echo htmlspecialchars($student['school_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo $student['parent_phone']; ?></td>
                                    <td><span class="badge badge-<?php echo $student['status']; ?>"><?php echo ucfirst($student['status']); ?></span></td>
                                    <td><a href="view-student.php?id=<?php echo $student['id']; ?>" class="btn-sm btn-primary">View</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                         </>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>