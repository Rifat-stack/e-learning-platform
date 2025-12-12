<?php
// index.php
$pageTitle = "Dashboard - E-Learning Platform";
include 'includes/header.php';
?>

<div class="row">
    <!-- Stats Cards -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Users</h6>
                        <h2 class="mb-0">
                            <?php
                            $result = $conn->query("SELECT COUNT(*) as total FROM users");
                            echo $result->fetch_assoc()['total'];
                            ?>
                        </h2>
                    </div>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Courses</h6>
                        <h2 class="mb-0">
                            <?php
                            $result = $conn->query("SELECT COUNT(*) as total FROM courses");
                            echo $result->fetch_assoc()['total'];
                            ?>
                        </h2>
                    </div>
                    <i class="fas fa-book fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Active Enrollments</h6>
                        <h2 class="mb-0">
                            <?php
                            $result = $conn->query("SELECT COUNT(*) as total FROM enrollments WHERE status='active'");
                            echo $result->fetch_assoc()['total'];
                            ?>
                        </h2>
                    </div>
                    <i class="fas fa-user-plus fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Completed Courses</h6>
                        <h2 class="mb-0">
                            <?php
                            $result = $conn->query("SELECT COUNT(*) as total FROM certificates");
                            echo $result->fetch_assoc()['total'];
                            ?>
                        </h2>
                    </div>
                    <i class="fas fa-certificate fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Activity -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Enrollments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT e.enrollment_date, e.status, 
                                   u.first_name, u.last_name,
                                   c.course_title
                            FROM enrollments e
                            JOIN users u ON e.student_id = u.user_id
                            JOIN courses c ON e.course_id = c.course_id
                            ORDER BY e.enrollment_date DESC LIMIT 10";
                            
                            $result = $conn->query($sql);
                            
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                                    echo "<td>" . $row['course_title'] . "</td>";
                                    echo "<td>" . $row['enrollment_date'] . "</td>";
                                    echo "<td><span class='badge bg-" . ($row['status'] == 'active' ? 'success' : 'warning') . "'>" . $row['status'] . "</span></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No recent enrollments</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Links -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="operations/create.php?table=users" class="list-group-item list-group-item-action">
                        <i class="fas fa-user-plus me-2"></i> Add New User
                    </a>
                    <a href="operations/create.php?table=courses" class="list-group-item list-group-item-action">
                        <i class="fas fa-book me-2"></i> Create New Course
                    </a>
                    <a href="operations/create.php?table=enrollments" class="list-group-item list-group-item-action">
                        <i class="fas fa-user-plus me-2"></i> New Enrollment
                    </a>
                    <a href="tables/content.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-file-upload me-2"></i> Upload Content
                    </a>
                    <a href="tables/quizzes.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-question-circle me-2"></i> Create Quiz
                    </a>
                </div>
            </div>
        </div>
        
        <!-- System Status -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">System Status</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <small>Database Connection</small>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 100%">Connected</div>
                    </div>
                </div>
                <div class="mb-2">
                    <small>Active Sessions</small>
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 75%">15 Active</div>
                    </div>
                </div>
                <div class="mb-2">
                    <small>Storage Usage</small>
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 60%">60% Used</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>