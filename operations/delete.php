<?php
// operations/delete.php
include '../db.php';

$table = isset($_GET['table']) ? $_GET['table'] : 'users';
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header("Location: ../tables/$table.php");
    exit;
}

// Get primary key for the table
function getPrimaryKey($table, $conn) {
    $result = $conn->query("SHOW KEYS FROM $table WHERE Key_name = 'PRIMARY'");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['Column_name'];
    }
    return 'id'; // default
}

$primaryKey = getPrimaryKey($table, $conn);

// Check if record exists and has no dependencies
$sql = "SELECT * FROM $table WHERE $primaryKey = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: ../tables/$table.php?error=Record not found");
    exit;
}

// Check for foreign key constraints (simplified version)
// In a real application, you should check all possible foreign key references

// Delete the record
$deleteSql = "DELETE FROM $table WHERE $primaryKey = ?";
$deleteStmt = $conn->prepare($deleteSql);
$deleteStmt->bind_param("i", $id);

if ($deleteStmt->execute()) {
    // Log the deletion activity
    $activitySql = "INSERT INTO activity_logs (user_id, activity_type, activity_description) 
                   VALUES (?, 'delete', ?)";
    $activityStmt = $conn->prepare($activitySql);
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    $description = "Deleted record from $table with ID: $id";
    $activityStmt->bind_param("is", $userId, $description);
    $activityStmt->execute();
    
    header("Location: ../tables/$table.php?success=Record deleted successfully");
} else {
    header("Location: ../tables/$table.php?error=" . urlencode($conn->error));
}

exit;
?>