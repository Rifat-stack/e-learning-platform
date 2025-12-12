<?php
// operations/update.php
$pageTitle = "Update Record";
include '../includes/header.php';

$table = isset($_GET['table']) ? $_GET['table'] : 'users';
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header("Location: ../tables/$table.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updates = [];
    $values = [];
    
    foreach ($_POST as $key => $value) {
        if ($key != 'submit' && $key != 'table' && $key != 'id') {
            $updates[] = "$key = ?";
            $values[] = $conn->real_escape_string($value);
        }
    }
    
    $values[] = $_POST['id'];
    $sql = "UPDATE $table SET " . implode(', ', $updates) . " WHERE " . getPrimaryKey($table) . " = ?";
    $stmt = $conn->prepare($sql);
    
    $types = str_repeat('s', count($values) - 1) . 's';
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        echo '<div class="alert alert-success">Record updated successfully!</div>';
        echo '<script>setTimeout(() => window.location.href = "../tables/' . $table . '.php", 2000);</script>';
    } else {
        echo '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
    }
}

// Get current record data
$primaryKey = getPrimaryKey($table);
$sql = "SELECT * FROM $table WHERE $primaryKey = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

function getPrimaryKey($table) {
    // This should be enhanced to dynamically get primary key
    $keys = [
        'users' => 'user_id',
        'courses' => 'course_id',
        'instructors' => 'instructor_id',
        // Add all other tables
    ];
    return $keys[$table] ?? 'id';
}
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Update <?php echo ucfirst(str_replace('_', ' ', $table)); ?></h5>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <input type="hidden" name="table" value="<?php echo $table; ?>">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            
            <?php
            $sql = "DESCRIBE $table";
            $descResult = $conn->query($sql);
            
            if ($descResult->num_rows > 0) {
                while($field = $descResult->fetch_assoc()) {
                    $fieldName = $field['Field'];
                    $type = $field['Type'];
                    
                    // Skip auto-increment fields and timestamps
                    if ($fieldName == 'created_at' || $fieldName == 'updated_at' || 
                        $field['Extra'] == 'auto_increment') {
                        continue;
                    }
                    
                    // Determine input type
                    $inputType = 'text';
                    if (strpos($type, 'int') !== false) $inputType = 'number';
                    if (strpos($type, 'date') !== false) $inputType = 'date';
                    if (strpos($type, 'time') !== false) $inputType = 'datetime-local';
                    if (strpos($type, 'text') !== false) $inputType = 'textarea';
                    if (strpos($type, 'enum') !== false) $inputType = 'select';
                    
                    echo '<div class="mb-3">';
                    echo '<label for="' . $fieldName . '" class="form-label">' . 
                         ucfirst(str_replace('_', ' ', $fieldName)) . ':</label>';
                    
                    $value = $row[$fieldName] ?? '';
                    
                    if ($inputType == 'textarea') {
                        echo '<textarea class="form-control" id="' . $fieldName . '" name="' . $fieldName . '" rows="3">' . 
                             htmlspecialchars($value) . '</textarea>';
                    } elseif ($inputType == 'select') {
                        echo '<select class="form-control" id="' . $fieldName . '" name="' . $fieldName . '">';
                        preg_match("/enum\('(.+)'\)/", $type, $matches);
                        $options = explode("','", $matches[1]);
                        foreach ($options as $option) {
                            $selected = ($value == $option) ? 'selected' : '';
                            echo '<option value="' . $option . '" ' . $selected . '>' . ucfirst($option) . '</option>';
                        }
                        echo '</select>';
                    } else {
                        echo '<input type="' . $inputType . '" class="form-control" id="' . $fieldName . '" 
                               name="' . $fieldName . '" value="' . htmlspecialchars($value) . '">';
                    }
                    echo '</div>';
                }
            }
            ?>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" name="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Record
                </button>
                <a href="../tables/<?php echo $table; ?>.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>