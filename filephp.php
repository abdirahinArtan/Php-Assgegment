<?php
// 1. Connection logic (Chapter 8, Slide 4 - Qaab ka duwan)
$db_host = 'mysql';
$db_admin = 'useerdb';
$db_key = 'db';
$db_name = 'db';

$conn = new mysqli($db_host, $db_admin, $db_key, $db_name);

if ($conn->connect_errno) {
    die("Xiriirka wuu xumaaday: " . $conn->connect_error);
}

// Variables-ka xogta lagu hayo
$key_id = 0;
$st_name = $st_age = $st_class = "";
$edit_mode = false;

// A. SAVE RECORD (Chapter 8)
if (isset($_POST['add_student_record'])) {
    $n = $conn->real_escape_string($_POST['std_name']);
    $a = $conn->real_escape_string($_POST['std_age']);
    $c = $conn->real_escape_string($_POST['std_class']);

    $conn->query("INSERT INTO studentes (name, age, class) VALUES ('$n', '$a', '$c')");
    header("Location: crud.php?msg=success");
}

// B. REMOVE RECORD (Chapter 8, Slide 18)
if (isset($_GET['action']) && $_GET['action'] == 'remove') {
    $id_to_kill = $_GET['id'];
    $conn->query("DELETE FROM studentes WHERE id = $id_to_kill");
    header("Location: crud.php?msg=deleted");
}

// C. EDIT RECORD (Soo qabashada xogta)
if (isset($_GET['action']) && $_GET['action'] == 'modify') {
    $id_to_edit = $_GET['id'];
    $edit_mode = true;
    $data = $conn->query("SELECT * FROM studentes WHERE id = $id_to_edit");
    $row_data = $data->fetch_assoc();
    
    $st_name  = $row_data['name'];
    $st_age   = $row_data['age'];
    $st_class = $row_data['class'];
    $key_id   = $row_data['id'];
}

// D. UPDATE RECORD
if (isset($_POST['save_changes'])) {
    $u_id = $_POST['target_id'];
    $u_n = $conn->real_escape_string($_POST['std_name']);
    $u_a = $conn->real_escape_string($_POST['std_age']);
    $u_c = $conn->real_escape_string($_POST['std_class']);

    $conn->query("UPDATE studentes SET name='$u_n', age='$u_a', class='$u_c' WHERE id=$u_id");
    header("Location: crud.php?msg=updated");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; }
        .sidebar-card { position: sticky; top: 20px; }
        .table-card { border-radius: 15px; overflow: hidden; }
        .btn-custom { border-radius: 20px; }
    </style>
</head>
<body>

<div class="container-fluid py-5 px-4">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow sidebar-card border-0">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h5 class="mb-0"><?php echo $edit_mode ? "Update Student" : "New Registration"; ?></h5>
                </div>
                <div class="card-body p-4">
                    <form action="crud.php" method="POST">
                        <input type="hidden" name="target_id" value="<?php echo $key_id; ?>">
                        
                        <div class="mb-3">
                            <label class="small fw-bold">Full Name</label>
                            <input type="text" name="std_name" class="form-control" value="<?php echo $st_name; ?>" placeholder="Enter name" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="small fw-bold">Age</label>
                                <input type="number" name="std_age" class="form-control" value="<?php echo $st_age; ?>" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="small fw-bold">Grade/Class</label>
                                <input type="text" name="std_class" class="form-control" value="<?php echo $st_class; ?>" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-3">
                            <?php if ($edit_mode): ?>
                                <button type="submit" name="save_changes" class="btn btn-primary btn-custom shadow">Update Record</button>
                                <a href="crud.php" class="btn btn-light btn-custom">Cancel</a>
                            <?php else: ?>
                                <button type="submit" name="add_student_record" class="btn btn-success btn-custom shadow">Submit Entry</button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow border-0 table-card">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-secondary">Registered Students</h5>
                    <span class="badge bg-primary rounded-pill">Total: <?php echo $conn->query("SELECT id FROM studentes")->num_rows; ?></span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Name</th>
                                    <th>Age</th>
                                    <th>Class</th>
                                    <th class="text-center">Manage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $records = $conn->query("SELECT * FROM studentes ORDER BY id ASC");
                                while ($item = $records->fetch_object()):
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-muted"><?php echo $item->id; ?></td>
                                    <td><?php echo $item->name; ?></td>
                                    <td><?php echo $item->age; ?> Years</td>
                                    <td><span class="badge bg-info text-dark"><?php echo $item->class; ?></span></td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm">
                                            <a href="crud.php?action=modify&id=<?php echo $item->id; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <a href="crud.php?action=remove&id=<?php echo $item->id; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Dhib ma kuu leedahay tirtirista?')">X</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>