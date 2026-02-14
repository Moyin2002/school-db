<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
if($_SESSION['role'] != 'class_rep'){
    header("Location: dashboard_student.php");
    exit();
}

// Handle Add/Edit/Delete operations
if(isset($_POST['add_entry'])){
    $day = mysqli_real_escape_string($conn, $_POST['day']);
    $time = mysqli_real_escape_string($conn, $_POST['time_slot']);
    $code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $title = mysqli_real_escape_string($conn, $_POST['course_title']);
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);
    
    $insert = mysqli_query($conn, "INSERT INTO timetable (day, time_slot, course_code, course_title, venue) 
                VALUES ('$day', '$time', '$code', '$title', '$venue')");
    if($insert){
        $success = "Timetable entry added successfully!";
    }
}

if(isset($_POST['update_entry'])){
    $id = $_POST['id'];
    $day = mysqli_real_escape_string($conn, $_POST['day']);
    $time = mysqli_real_escape_string($conn, $_POST['time_slot']);
    $code = mysqli_real_escape_string($conn, $_POST['course_code']);
    $title = mysqli_real_escape_string($conn, $_POST['course_title']);
    $venue = mysqli_real_escape_string($conn, $_POST['venue']);
    
    $update = mysqli_query($conn, "UPDATE timetable SET day='$day', time_slot='$time', 
                course_code='$code', course_title='$title', venue='$venue' WHERE id=$id");
    if($update){
        $success = "Timetable entry updated successfully!";
    }
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM timetable WHERE id=$id");
    header("Location: dashboard_rep.php");
    exit();
}

// Fetch all timetable entries
$result = mysqli_query($conn, "SELECT * FROM timetable ORDER BY FIELD(day,'Monday','Tuesday','Wednesday','Thursday','Friday'), time_slot ASC");

// Fetch single entry for editing
$edit_entry = null;
if(isset($_GET['edit'])){
    $edit_id = $_GET['edit'];
    $edit_result = mysqli_query($conn, "SELECT * FROM timetable WHERE id=$edit_id");
    $edit_entry = mysqli_fetch_assoc($edit_result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Rep Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f9fc;
            font-family: 'Segoe UI', sans-serif;
        }
        .dashboard-container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 15px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .btn-action {
            padding: 5px 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <div class="text-center mb-4">
        <h2>Welcome Class Rep, <?php echo $_SESSION['full_name']; ?> 👑</h2>
        <p>Manage Your Class Timetable</p>
    </div>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <!-- Add/Edit Form -->
    <div class="card p-4">
        <h4><?php echo $edit_entry ? 'Edit Entry' : 'Add New Entry'; ?></h4>
        <form method="POST">
            <?php if($edit_entry): ?>
                <input type="hidden" name="id" value="<?php echo $edit_entry['id']; ?>">
            <?php endif; ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Day</label>
                    <select name="day" class="form-control" required>
                        <option value="">Select Day</option>
                        <?php 
                        $days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
                        foreach($days as $d): 
                            $selected = ($edit_entry && $edit_entry['day'] == $d) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $d; ?>" <?php echo $selected; ?>><?php echo $d; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Time Slot</label>
                    <input type="text" name="time_slot" class="form-control" 
                           placeholder="e.g., 8:00 AM - 10:00 AM" 
                           value="<?php echo $edit_entry ? $edit_entry['time_slot'] : ''; ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Course Code</label>
                    <input type="text" name="course_code" class="form-control" 
                           placeholder="e.g., CSC101" 
                           value="<?php echo $edit_entry ? $edit_entry['course_code'] : ''; ?>" required>
                </div>
                <div class="col-md-8">
                    <label>Course Title</label>
                    <input type="text" name="course_title" class="form-control" 
                           placeholder="e.g., Introduction to Programming" 
                           value="<?php echo $edit_entry ? $edit_entry['course_title'] : ''; ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Venue</label>
                <input type="text" name="venue" class="form-control" 
                       placeholder="e.g., Room 101" 
                       value="<?php echo $edit_entry ? $edit_entry['venue'] : ''; ?>" required>
            </div>

            <button type="submit" name="<?php echo $edit_entry ? 'update_entry' : 'add_entry'; ?>" 
                    class="btn btn-primary">
                <?php echo $edit_entry ? 'Update Entry' : 'Add Entry'; ?>
            </button>
            
            <?php if($edit_entry): ?>
                <a href="dashboard_rep.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Timetable List -->
    <div class="card p-4">
        <h4>Current Timetable</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Course Code</th>
                        <th>Course Title</th>
                        <th>Venue</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['day']; ?></td>
                            <td><?php echo $row['time_slot']; ?></td>
                            <td><?php echo $row['course_code']; ?></td>
                            <td><?php echo $row['course_title']; ?></td>
                            <td><?php echo $row['venue']; ?></td>
                            <td>
                                <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-action btn-sm">Edit</a>
                                <a href="?delete=<?php echo $row['id']; ?>" 
                                   class="btn btn-danger btn-action btn-sm" 
                                   onclick="return confirm('Are you sure you want to delete this entry?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
    </div>
</div>
</body>
</html>