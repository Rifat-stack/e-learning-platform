<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Learning Platform</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> Smart E-Learning
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home"></i> Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="tablesDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-database"></i> Database Tables
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="tables/users.php"><i class="fas fa-users"></i> Users</a></li>
                            <li><a class="dropdown-item" href="tables/profiles.php"><i class="fas fa-id-card"></i> Profiles</a></li>
                            <li><a class="dropdown-item" href="tables/courses.php"><i class="fas fa-book"></i> Courses</a></li>
                            <li><a class="dropdown-item" href="tables/instructors.php"><i class="fas fa-chalkboard-teacher"></i> Instructors</a></li>
                            <li><a class="dropdown-item" href="tables/ratings.php"><i class="fas fa-star"></i> Ratings & Reviews</a></li>
                            <li><a class="dropdown-item" href="tables/content.php"><i class="fas fa-file-alt"></i> Content</a></li>
                            <li><a class="dropdown-item" href="tables/resources.php"><i class="fas fa-download"></i> Resources</a></li>
                            <li><a class="dropdown-item" href="tables/discussions.php"><i class="fas fa-comments"></i> Discussions</a></li>
                            <li><a class="dropdown-item" href="tables/enrollments.php"><i class="fas fa-user-plus"></i> Enrollments</a></li>
                            <li><a class="dropdown-item" href="tables/progress.php"><i class="fas fa-chart-line"></i> Progress</a></li>
                            <li><a class="dropdown-item" href="tables/certificates.php"><i class="fas fa-certificate"></i> Certificates</a></li>
                            <li><a class="dropdown-item" href="tables/quizzes.php"><i class="fas fa-question-circle"></i> Quizzes</a></li>
                            <li><a class="dropdown-item" href="tables/scores.php"><i class="fas fa-chart-bar"></i> Scores</a></li>
                            <li><a class="dropdown-item" href="tables/performance_reports.php"><i class="fas fa-chart-pie"></i> Performance Reports</a></li>
                            <li><a class="dropdown-item" href="tables/activity_logs.php"><i class="fas fa-history"></i> Activity Logs</a></li>
                            <li><a class="dropdown-item" href="tables/reports.php"><i class="fas fa-file-alt"></i> Reports</a></li>
                            <li><a class="dropdown-item" href="tables/system_settings.php"><i class="fas fa-cogs"></i> System Settings</a></li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-user"></i> 
                            <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
                <div class="position-sticky pt-3">
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mb-1 text-muted">
                        <span>Quick Actions</span>
                    </h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="operations/create.php?table=users">
                                <i class="fas fa-plus-circle"></i> Add New User
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="operations/create.php?table=courses">
                                <i class="fas fa-plus-circle"></i> Add New Course
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="operations/create.php?table=enrollments">
                                <i class="fas fa-user-plus"></i> New Enrollment
                            </a>
                        </li>
                    </ul>
                    
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                        <span>Statistics</span>
                    </h6>
                    <ul class="nav flex-column mb-2">
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-users"></i> Total Users: 
                                <?php 
                                    include '../db.php';
                                    $result = $conn->query("SELECT COUNT(*) as total FROM users");
                                    echo $result->fetch_assoc()['total'];
                                ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-book"></i> Total Courses: 
                                <?php 
                                    $result = $conn->query("SELECT COUNT(*) as total FROM courses");
                                    echo $result->fetch_assoc()['total'];
                                ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-chart-line"></i> Active Enrollments: 
                                <?php 
                                    $result = $conn->query("SELECT COUNT(*) as total FROM enrollments WHERE status='active'");
                                    echo $result->fetch_assoc()['total'];
                                ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <?php 
                            // Set page title dynamically
                            $pageTitle = isset($pageTitle) ? $pageTitle : 'Dashboard';
                            echo $pageTitle;
                        ?>
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Print</button>
                        </div>
                    </div>
                </div>