<?php
// operations/create.php
$pageTitle = "Create New Record";
include '../includes/header.php';

$table = isset($_GET['table']) ? $_GET['table'] : 'users';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $columns = [];
    $values = [];
    $placeholders = [];
    
    foreach ($_POST as $key => $value) {
        if ($key != 'submit' && $key != 'table') {
            $columns[] = $key;
            $values[] = $conn->real_escape_string($value);
            $placeholders[] = '?';
        }
    }
    
    $sql = "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
    $stmt = $conn->prepare($sql);
    
    // Bind parameters based on types
    $types = str_repeat('s', count($values));
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        echo '<div class="alert alert-success">Record created successfully!</div>';
        echo '<script>setTimeout(() => window.location.href = "../tables/' . $table . '.php", 2000);</script>';
    } else {
        echo '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
    }
}

// Get table structure to generate form
$sql = "DESCRIBE $table";
$result = $conn->query($sql);
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Create New <?php echo ucfirst(str_replace('_', ' ', $table)); ?></h5>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <input type="hidden" name="table" value="<?php echo $table; ?>">
            
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $field = $row['Field'];
                    $type = $row['Type'];
                    $key = $row['Key'];
                    
                    // Skip auto-increment fields and timestamps
                    if ($field == 'created_at' || $field == 'updated_at' || 
                        $field == 'certificate_id' || $field == 'user_id' && strpos($type, 'auto_increment') !== false) {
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
                    echo '<label for="' . $field . '" class="form-label">' . 
                         ucfirst(str_replace('_', ' ', $field)) . ':</label>';
                    
                    if ($inputType == 'textarea') {
                        echo '<textarea class="form-control" id="' . $field . '" name="' . $field . '" rows="3"></textarea>';
                    } elseif ($inputType == 'select') {
                        echo '<select class="form-control" id="' . $field . '" name="' . $field . '">';
                        // Parse enum values
                        preg_match("/enum\('(.+)'\)/", $type, $matches);
                        $options = explode("','", $matches[1]);
                        foreach ($options as $option) {
                            echo '<option value="' . $option . '">' . ucfirst($option) . '</option>';
                        }
                        echo '</select>';
                    } else {
                        echo '<input type="' . $inputType . '" class="form-control" id="' . $field . '" name="' . $field . '">';
                    }
                    echo '</div>';
                }
            }
            ?>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button type="submit" name="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Record
                </button>
                <a href="../tables/<?php echo $table; ?>.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>