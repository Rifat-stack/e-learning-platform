<?php
// tables/users.php
$pageTitle = "Users Management";
include '../includes/header.php';

// Handle actions
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    
    if ($action == 'delete' && $id) {
        $sql = "DELETE FROM users WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo '<div class="alert alert-success">User deleted successfully!</div>';
        }
    }
}
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Users List</h5>
        <a href="../operations/create.php?table=users" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New User
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM users ORDER BY user_id DESC";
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
                            echo "<td>" . date('M d, Y', strtotime($row['created_at'])) . "</td>";
                            echo "<td>
                                <a href='../operations/read.php?table=users&id=" . $row['user_id'] . "' class='btn btn-sm btn-info'>
                                    <i class='fas fa-eye'></i>
                                </a>
                                <a href='../operations/update.php?table=users&id=" . $row['user_id'] . "' class='btn btn-sm btn-warning'>
                                    <i class='fas fa-edit'></i>
                                </a>
                                <button onclick='confirmDelete(\"users\", " . $row['user_id'] . ")' class='btn btn-sm btn-danger'>
                                    <i class='fas fa-trash'></i>
                                </button>
                            </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6>User Statistics</h6>
            </div>
            <div class="card-body">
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
                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Total Users:</span>
                        <span class="badge bg-primary"><?php echo $stats['total']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Students:</span>
                        <span class="badge bg-info"><?php echo $stats['students']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Instructors:</span>
                        <span class="badge bg-warning"><?php echo $stats['instructors']; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Admins:</span>
                        <span class="badge bg-danger"><?php echo $stats['admins']; ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="../operations/create.php?table=users&role=student" class="btn btn-outline-primary">
                        <i class="fas fa-user-graduate"></i> Add Student
                    </a>
                    <a href="../operations/create.php?table=users&role=instructor" class="btn btn-outline-warning">
                        <i class="fas fa-chalkboard-teacher"></i> Add Instructor
                    </a>
                    <a href="../operations/create.php?table=users&role=admin" class="btn btn-outline-danger">
                        <i class="fas fa-user-shield"></i> Add Admin
                    </a>
                    <a href="../operations/export.php?table=users" class="btn btn-outline-success">
                        <i class="fas fa-download"></i> Export Users
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>