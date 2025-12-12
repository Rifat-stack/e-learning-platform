<?php
// view.php - Complete website view showing all tables and relationships
$pageTitle = "Complete System View";
include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-globe"></i> E-Learning Platform - Complete System Overview</h4>
            </div>
            <div class="card-body">
                <p class="lead">View all database tables and their relationships in one comprehensive interface.</p>
                <div class="row">
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2><?php 
                                    $result = $conn->query("SELECT COUNT(*) as total FROM users");
                                    echo $result->fetch_assoc()['total'];
                                ?></h2>
                                <p class="text-muted">Total Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2><?php 
                                    $result = $conn->query("SELECT COUNT(*) as total FROM courses");
                                    echo $result->fetch_assoc()['total'];
                                ?></h2>
                                <p class="text-muted">Total Courses</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2><?php 
                                    $result = $conn->query("SELECT COUNT(*) as total FROM enrollments");
                                    echo $result->fetch_assoc()['total'];
                                ?></h2>
                                <p class="text-muted">Total Enrollments</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h2><?php 
                                    $result = $conn->query("SELECT COUNT(*) as total FROM content");
                                    echo $result->fetch_assoc()['total'];
                                ?></h2>
                                <p class="text-muted">Content Items</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs for different views -->
<ul class="nav nav-tabs" id="systemTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button">
            <i class="fas fa-users"></i> Users & Profiles
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="courses-tab" data-bs-toggle="tab" data-bs-target="#courses" type="button">
            <i class="fas fa-book"></i> Courses & Content
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="learning-tab" data-bs-toggle="tab" data-bs-target="#learning" type="button">
            <i class="fas fa-chart-line"></i> Learning & Progress
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="assessment-tab" data-bs-toggle="tab" data-bs-target="#assessment" type="button">
            <i class="fas fa-question-circle"></i> Assessments
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="system-tab" data-bs-toggle="tab" data-bs-target="#system" type="button">
            <i class="fas fa-cogs"></i> System Data
        </button>
    </li>
</ul>

<div class="tab-content" id="systemTabsContent">
    
    <!-- Tab 1: Users & Profiles -->
    <div class="tab-pane fade show active" id="users" role="tabpanel">
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-users"></i> Users Table</h5>
                        <a href="tables/users.php" class="btn btn-sm btn-primary">View Full Table</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-sm table-hover">
                                <thead class="sticky-top bg-white">
                                    <tr>
                                        <th>ID</th>
                                        <th>Username</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT user_id, username, first_name, last_name, email, role, is_active 
                                            FROM users ORDER BY user_id DESC LIMIT 10";
                                    $result = $conn->query($sql);
                                    
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['user_id'] . "</td>";
                                            echo "<td>" . $row['username'] . "</td>";
                                            echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                                            echo "<td>" . $row['email'] . "</td>";
                                            echo "<td><span class='badge bg-" . 
                                                ($row['role'] == 'admin' ? 'danger' : 
                                                 ($row['role'] == 'instructor' ? 'warning' : 'info')) . "'>" . 
                                                $row['role'] . "</span></td>";
                                            echo "<td><span class='badge bg-" . ($row['is_active'] ? 'success' : 'secondary') . "'>" . 
                                                ($row['is_active'] ? 'Active' : 'Inactive') . "</span></td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-id-card"></i> User Profiles</h5>
                        <a href="tables/profiles.php" class="btn btn-sm btn-primary">View Full Table</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-sm table-hover">
                                <thead class="sticky-top bg-white">
                                    <tr>
                                        <th>User ID</th>
                                        <th>Learning Goals</th>
                                        <th>Education Level</th>
                                        <th>Skills</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT p.user_id, p.learning_goals, p.education_level, p.skills, 
                                                   u.first_name, u.last_name
                                            FROM profiles p
                                            JOIN users u ON p.user_id = u.user_id
                                            LIMIT 10";
                                    $result = $conn->query($sql);
                                    
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['user_id'] . " (" . $row['first_name'] . " " . $row['last_name'] . ")</td>";
                                            echo "<td>" . (strlen($row['learning_goals']) > 50 ? 
                                                substr($row['learning_goals'], 0, 50) . "..." : $row['learning_goals']) . "</td>";
                                            echo "<td>" . ($row['education_level'] ?: 'Not specified') . "</td>";
                                            echo "<td>" . (strlen($row['skills']) > 50 ? 
                                                substr($row['skills'], 0, 50) . "..." : ($row['skills'] ?: 'None')) . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4'>No profiles found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-pie"></i> User Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <?php
                                $stats = $conn->query("
                                    SELECT 
                                        COUNT(*) as total,
                                        SUM(role = 'student') as students,
                                        SUM(role = 'instructor') as instructors,
                                        SUM(role = 'admin') as admins,
                                        SUM(is_active = 1) as active,
                                        SUM(is_active = 0) as inactive
                                    FROM users
                                ")->fetch_assoc();
                                ?>
                                <canvas id="userRoleChart" height="200"></canvas>
                            </div>
                            <div class="col-md-6">
                                <h6>Quick User Insights:</h6>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Total Registered Users
                                        <span class="badge bg-primary rounded-pill"><?php echo $stats['total']; ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Active Users
                                        <span class="badge bg-success rounded-pill"><?php echo $stats['active']; ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Inactive Users
                                        <span class="badge bg-secondary rounded-pill"><?php echo $stats['inactive']; ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Average Users per Role
                                        <span class="badge bg-info rounded-pill"><?php echo round($stats['total']/3, 1); ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tab 2: Courses & Content -->
    <div class="tab-pane fade" id="courses" role="tabpanel">
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-book"></i> Courses</h5>
                        <a href="tables/courses.php" class="btn btn-sm btn-primary">View Full Table</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-sm table-hover">
                                <thead class="sticky-top bg-white">
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Difficulty</th>
                                        <th>Instructor</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT c.*, u.first_name, u.last_name 
                                            FROM courses c 
                                            LEFT JOIN users u ON c.instructor_id = u.user_id 
                                            ORDER BY course_id DESC LIMIT 10";
                                    $result = $conn->query($sql);
                                    
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['course_id'] . "</td>";
                                            echo "<td>" . substr($row['course_title'], 0, 30) . 
                                                 (strlen($row['course_title']) > 30 ? "..." : "") . "</td>";
                                            echo "<td>" . ($row['category'] ?: 'Uncategorized') . "</td>";
                                            echo "<td><span class='badge bg-" . 
                                                ($row['difficulty_level'] == 'beginner' ? 'success' : 
                                                 ($row['difficulty_level'] == 'intermediate' ? 'warning' : 'danger')) . "'>" . 
                                                $row['difficulty_level'] . "</span></td>";
                                            echo "<td>" . ($row['first_name'] ? $row['first_name'] . " " . $row['last_name'] : 'Not assigned') . "</td>";
                                            echo "<td><span class='badge bg-" . ($row['is_published'] ? 'success' : 'secondary') . "'>" . 
                                                ($row['is_published'] ? 'Published' : 'Draft') . "</span></td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-file-alt"></i> Course Content</h5>
                        <a href="tables/content.php" class="btn btn-sm btn-primary">View Full Table</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-sm table-hover">
                                <thead class="sticky-top bg-white">
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Course</th>
                                        <th>Type</th>
                                        <th>Duration</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT c.content_id, c.title, c.content_type, c.duration_minutes, 
                                                   cr.course_title
                                            FROM content c
                                            JOIN courses cr ON c.course_id = cr.course_id
                                            ORDER BY c.content_id DESC LIMIT 10";
                                    $result = $conn->query($sql);
                                    
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['content_id'] . "</td>";
                                            echo "<td>" . substr($row['title'], 0, 30) . 
                                                 (strlen($row['title']) > 30 ? "..." : "") . "</td>";
                                            echo "<td>" . substr($row['course_title'], 0, 20) . 
                                                 (strlen($row['course_title']) > 20 ? "..." : "") . "</td>";
                                            echo "<td><span class='badge bg-" . 
                                                ($row['content_type'] == 'video' ? 'danger' : 
                                                 ($row['content_type'] == 'pdf' ? 'primary' : 
                                                  ($row['content_type'] == 'presentation' ? 'warning' : 'info'))) . "'>" . 
                                                ucfirst($row['content_type']) . "</span></td>";
                                            echo "<td>" . ($row['duration_minutes'] ? $row['duration_minutes'] . " min" : 'N/A') . "</td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-star"></i> Course Ratings</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Student</th>
                                        <th>Rating</th>
                                        <th>Review</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT rr.rating_value, rr.review_text, 
                                                   c.course_title, u.first_name, u.last_name
                                            FROM ratings_reviews rr
                                            JOIN courses c ON rr.course_id = c.course_id
                                            JOIN users u ON rr.student_id = u.user_id
                                            ORDER BY rr.created_at DESC LIMIT 5";
                                    $result = $conn->query($sql);
                                    
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . substr($row['course_title'], 0, 20) . "...</td>";
                                            echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                                            echo "<td>";
                                            for ($i = 1; $i <= 5; $i++) {
                                                echo "<i class='fas fa-star" . ($i <= $row['rating_value'] ? " text-warning" : " text-muted") . "'></i>";
                                            }
                                            echo " (" . $row['rating_value'] . ")</td>";
                                            echo "<td>" . (strlen($row['review_text']) > 30 ? 
                                                substr($row['review_text'], 0, 30) . "..." : ($row['review_text'] ?: 'No review')) . "</td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chalkboard-teacher"></i> Instructors</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $sql = "SELECT i.*, u.first_name, u.last_name, u.email,
                                       (SELECT COUNT(*) FROM courses WHERE instructor_id = i.user_id) as course_count
                                FROM instructors i
                                JOIN users u ON i.user_id = u.user_id
                                LIMIT 5";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<div class="mb-3 p-2 border rounded">';
                                echo '<strong>' . $row['first_name'] . ' ' . $row['last_name'] . '</strong>';
                                echo '<div class="small text-muted">' . $row['expertise_area'] . '</div>';
                                echo '<div class="small">';
                                echo '<span class="badge bg-info">' . $row['course_count'] . ' courses</span> ';
                                echo '<span class="badge bg-warning">' . $row['experience_years'] . ' years exp</span> ';
                                echo '<span class="badge bg-success">Rating: ' . $row['rating'] . '/5</span>';
                                echo '</div>';
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tab 3: Learning & Progress -->
    <div class="tab-pane fade" id="learning" role="tabpanel">
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-user-plus"></i> Enrollments</h5>
                        <a href="tables/enrollments.php" class="btn btn-sm btn-primary">View Full Table</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Enrollment ID</th>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Enrollment Date</th>
                                        <th>Progress</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT e.*, 
                                                   u.first_name, u.last_name,
                                                   c.course_title
                                            FROM enrollments e
                                            JOIN users u ON e.student_id = u.user_id
                                            JOIN courses c ON e.course_id = c.course_id
                                            ORDER BY e.enrollment_id DESC LIMIT 15";
                                    $result = $conn->query($sql);
                                    
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['enrollment_id'] . "</td>";
                                            echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                                            echo "<td>" . substr($row['course_title'], 0, 30) . 
                                                 (strlen($row['course_title']) > 30 ? "..." : "") . "</td>";
                                            echo "<td>" . date('M d, Y', strtotime($row['enrollment_date'])) . "</td>";
                                            echo "<td>
                                                <div class='progress' style='height: 10px;'>
                                                    <div class='progress-bar bg-" . 
                                                        ($row['progress_percentage'] == 100 ? 'success' : 
                                                         ($row['progress_percentage'] > 50 ? 'info' : 'warning')) . "' 
                                                        style='width: " . $row['progress_percentage'] . "%'>
                                                    </div>
                                                </div>
                                                <small>" . $row['progress_percentage'] . "%</small>
                                            </td>";
                                            echo "<td><span class='badge bg-" . 
                                                ($row['status'] == 'active' ? 'success' : 
                                                 ($row['status'] == 'completed' ? 'primary' : 'secondary')) . "'>" . 
                                                ucfirst($row['status']) . "</span></td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-line"></i> Learning Progress</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $sql = "SELECT 
                                SUM(status = 'completed') as completed,
                                SUM(status = 'active') as active,
                                SUM(status = 'dropped') as dropped,
                                AVG(progress_percentage) as avg_progress
                                FROM enrollments";
                        $progress = $conn->query($sql)->fetch_assoc();
                        ?>
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="display-6 text-success"><?php echo $progress['completed']; ?></div>
                                <small>Completed</small>
                            </div>
                            <div class="col-4">
                                <div class="display-6 text-primary"><?php echo $progress['active']; ?></div>
                                <small>Active</small>
                            </div>
                            <div class="col-4">
                                <div class="display-6 text-secondary"><?php echo $progress['dropped']; ?></div>
                                <small>Dropped</small>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Average Progress</span>
                                <span><?php echo round($progress['avg_progress'], 1); ?>%</span>
                            </div>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar progress-bar-striped" 
                                     style="width: <?php echo $progress['avg_progress']; ?>%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-certificate"></i> Certificates Issued</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Certificate #</th>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Issue Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT c.certificate_number, c.issue_date,
                                                   u.first_name, u.last_name,
                                                   cr.course_title
                                            FROM certificates c
                                            JOIN enrollments e ON c.enrollment_id = e.enrollment_id
                                            JOIN users u ON e.student_id = u.user_id
                                            JOIN courses cr ON e.course_id = cr.course_id
                                            ORDER BY c.issue_date DESC LIMIT 5";
                                    $result = $conn->query($sql);
                                    
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td><code>" . substr($row['certificate_number'], 0, 8) . "...</code></td>";
                                            echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                                            echo "<td>" . substr($row['course_title'], 0, 20) . "...</td>";
                                            echo "<td>" . date('M d, Y', strtotime($row['issue_date'])) . "</td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tab 4: Assessments -->
    <div class="tab-pane fade" id="assessment" role="tabpanel">
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-question-circle"></i> Quizzes</h5>
                        <a href="tables/quizzes.php" class="btn btn-sm btn-primary">View Full Table</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm table-hover">
                                <thead class="sticky-top bg-white">
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Course</th>
                                        <th>Type</th>
                                        <th>Questions</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT q.*, c.course_title
                                            FROM quizzes q
                                            JOIN courses c ON q.course_id = c.course_id
                                            ORDER BY q.quiz_id DESC LIMIT 10";
                                    $result = $conn->query($sql);
                                    
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['quiz_id'] . "</td>";
                                            echo "<td>" . substr($row['title'], 0, 25) . 
                                                 (strlen($row['title']) > 25 ? "..." : "") . "</td>";
                                            echo "<td>" . substr($row['course_title'], 0, 20) . "...</td>";
                                            echo "<td><span class='badge bg-" . 
                                                ($row['quiz_type'] == 'graded' ? 'danger' : 
                                                 ($row['quiz_type'] == 'final' ? 'warning' : 'info')) . "'>" . 
                                                ucfirst($row['quiz_type']) . "</span></td>";
                                            echo "<td>" . $row['total_questions'] . "</td>";
                                            echo "<td><span class='badge bg-" . ($row['is_active'] ? 'success' : 'secondary') . "'>" . 
                                                ($row['is_active'] ? 'Active' : 'Inactive') . "</span></td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Quiz Scores</h5>
                        <a href="tables/scores.php" class="btn btn-sm btn-primary">View Full Table</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm table-hover">
                                <thead class="sticky-top bg-white">
                                    <tr>
                                        <th>Student</th>
                                        <th>Quiz</th>
                                        <th>Score</th>
                                        <th>Percentage</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT s.*, 
                                                   u.first_name, u.last_name,
                                                   q.title as quiz_title
                                            FROM scores s
                                            JOIN users u ON s.student_id = u.user_id
                                            JOIN quizzes q ON s.quiz_id = q.quiz_id
                                            ORDER BY s.completed_at DESC LIMIT 10";
                                    $result = $conn->query($sql);
                                    
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                                            echo "<td>" . substr($row['quiz_title'], 0, 20) . "...</td>";
                                            echo "<td>" . $row['score'] . "/" . $row['total_marks'] . "</td>";
                                            echo "<td>
                                                <div class='progress' style='height: 8px;'>
                                                    <div class='progress-bar bg-" . 
                                                        ($row['percentage'] >= 70 ? 'success' : 
                                                         ($row['percentage'] >= 50 ? 'warning' : 'danger')) . "' 
                                                        style='width: " . $row['percentage'] . "%'>
                                                    </div>
                                                </div>
                                                <small>" . $row['percentage'] . "%</small>
                                            </td>";
                                            echo "<td>" . date('M d', strtotime($row['completed_at'])) . "</td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Performance Reports (AI-Based)</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $sql = "SELECT pr.*, 
                                       u.first_name, u.last_name,
                                       c.course_title
                                FROM performance_reports pr
                                JOIN users u ON pr.student_id = u.user_id
                                JOIN courses c ON pr.course_id = c.course_id
                                ORDER BY pr.generated_at DESC LIMIT 3";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<div class="mb-3 p-3 border rounded bg-light">';
                                echo '<div class="d-flex justify-content-between align-items-center mb-2">';
                                echo '<strong>' . $row['first_name'] . ' ' . $row['last_name'] . ' - ' . $row['course_title'] . '</strong>';
                                echo '<span class="badge bg-info">' . ucfirst($row['generated_by']) . ' Generated</span>';
                                echo '</div>';
                                echo '<div class="row">';
                                echo '<div class="col-md-4">';
                                echo '<div class="mb-2"><strong>Overall Score:</strong> ' . $row['overall_score'] . '/100</div>';
                                echo '<div class="mb-2"><strong>Attendance:</strong> ' . $row['attendance_percentage'] . '%</div>';
                                echo '<div class="mb-2"><strong>Engagement:</strong> ' . $row['engagement_score'] . '/10</div>';
                                echo '</div>';
                                echo '<div class="col-md-4">';
                                echo '<div class="mb-2"><strong>Strengths:</strong><br>' . 
                                     (strlen($row['strengths']) > 50 ? substr($row['strengths'], 0, 50) . "..." : $row['strengths']) . '</div>';
                                echo '</div>';
                                echo '<div class="col-md-4">';
                                echo '<div class="mb-2"><strong>Recommendations:</strong><br>' . 
                                     (strlen($row['recommendations']) > 50 ? substr($row['recommendations'], 0, 50) . "..." : $row['recommendations']) . '</div>';
                                echo '</div>';
                                echo '</div>';
                                echo '<div class="small text-muted mt-2">Generated: ' . date('M d, Y H:i', strtotime($row['generated_at'])) . '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p class="text-muted">No performance reports generated yet.</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tab 5: System Data -->
    <div class="tab-pane fade" id="system" role="tabpanel">
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-database"></i> All Database Tables Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Table Name</th>
                                        <th>Description</th>
                                        <th>Row Count</th>
                                        <th>Last Updated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $tables = [
                                        'users' => 'User accounts and basic information',
                                        'profiles' => 'Extended user profile information',
                                        'courses' => 'Course catalog and details',
                                        'instructors' => 'Instructor profiles and expertise',
                                        'ratings_reviews' => 'Course ratings and reviews',
                                        'content' => 'Learning materials and resources',
                                        'resources' => 'Downloadable course resources',
                                        'discussions' => 'Course discussions and Q&A',
                                        'enrollments' => 'Student course enrollments',
                                        'progress' => 'Learning progress tracking',
                                        'certificates' => 'Course completion certificates',
                                        'quizzes' => 'Assessment quizzes',
                                        'scores' => 'Quiz scores and results',
                                        'performance_reports' => 'AI-generated performance insights',
                                        'activity_logs' => 'System activity tracking',
                                        'reports' => 'Analytical reports',
                                        'system_settings' => 'Platform configuration settings'
                                    ];
                                    
                                    foreach ($tables as $table => $description) {
                                        $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
                                        $count = $count_result ? $count_result->fetch_assoc()['count'] : 0;
                                        
                                        echo "<tr>";
                                        echo "<td><strong>" . $table . "</strong></td>";
                                        echo "<td>" . $description . "</td>";
                                        echo "<td><span class='badge bg-primary'>" . $count . " rows</span></td>";
                                        echo "<td>" . date('Y-m-d') . "</td>";
                                        echo "<td>
                                            <a href='tables/" . str_replace('_', '', $table) . ".php' class='btn btn-sm btn-outline-primary'>
                                                <i class='fas fa-eye'></i> View
                                            </a>
                                            <a href='operations/create.php?table=" . $table . "' class='btn btn-sm btn-outline-success'>
                                                <i class='fas fa-plus'></i> Add
                                            </a>
                                        </td>";
                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-history"></i> Recent Activity Logs</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Activity</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT al.*, u.username
                                            FROM activity_logs al
                                            LEFT JOIN users u ON al.user_id = u.user_id
                                            ORDER BY al.created_at DESC LIMIT 10";
                                    $result = $conn->query($sql);
                                    
                                    if ($result && $result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . ($row['username'] ?: 'System') . "</td>";
                                            echo "<td>" . substr($row['activity_description'], 0, 40) . 
                                                 (strlen($row['activity_description']) > 40 ? "..." : "") . "</td>";
                                            echo "<td>" . date('H:i', strtotime($row['created_at'])) . "</td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-cogs"></i> System Settings</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $sql = "SELECT * FROM system_settings LIMIT 5";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<div class="mb-2 d-flex justify-content-between align-items-center border-bottom pb-2">';
                                echo '<div>';
                                echo '<strong>' . $row['setting_key'] . '</strong><br>';
                                echo '<small class="text-muted">' . $row['description'] . '</small>';
                                echo '</div>';
                                echo '<div>';
                                echo '<span class="badge bg-" . ($row['is_editable'] ? 'success' : 'secondary') . "'>";
                                echo $row['setting_value'];
                                echo '</span>';
                                echo '</div>';
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-project-diagram"></i> Database Relationships</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center">
                            <div class="mb-3">
                                <img src="https://via.placeholder.com/800x400.png?text=Database+Schema+Diagram" 
                                     class="img-fluid rounded border" alt="Database Schema">
                            </div>
                            <p class="text-muted">This diagram shows how all 17 tables are interconnected in the e-learning platform.</p>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6>Core Entities</h6>
                                            <ul class="list-unstyled">
                                                <li>• Users → Profiles</li>
                                                <li>• Users → Instructors</li>
                                                <li>• Users → Enrollments</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6>Learning Path</h6>
                                            <ul class="list-unstyled">
                                                <li>• Courses → Content</li>
                                                <li>• Enrollments → Progress</li>
                                                <li>• Progress → Certificates</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6>Assessment Flow</h6>
                                            <ul class="list-unstyled">
                                                <li>• Courses → Quizzes</li>
                                                <li>• Quizzes → Scores</li>
                                                <li>• Scores → Performance Reports</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // User Role Chart
    const userRoleCtx = document.getElementById('userRoleChart');
    if (userRoleCtx) {
        new Chart(userRoleCtx, {
            type: 'pie',
            data: {
                labels: ['Students', 'Instructors', 'Admins'],
                datasets: [{
                    data: [
                        <?php echo $stats['students']; ?>,
                        <?php echo $stats['instructors']; ?>,
                        <?php echo $stats['admins']; ?>
                    ],
                    backgroundColor: [
                        '#0dcaf0', // info
                        '#ffc107', // warning
                        '#dc3545'  // danger
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
    
    // Tab activation with URL hash
    const hash = window.location.hash;
    if (hash) {
        const tab = document.querySelector(`[data-bs-target="${hash}"]`);
        if (tab) {
            new bootstrap.Tab(tab).show();
        }
    }
    
    // Update URL when tabs change
    const tabEls = document.querySelectorAll('button[data-bs-toggle="tab"]');
    tabEls.forEach(tab => {
        tab.addEventListener('shown.bs.tab', function (event) {
            const hash = event.target.getAttribute('data-bs-target');
            window.location.hash = hash;
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>