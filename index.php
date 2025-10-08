<?php
session_start();
require_once "StudentDatabase.php"; // ✅ include the database class

// Get edit ID if editing
$editIndex = $_GET['edit'] ?? null;
$image = $name = $email = $digit = $age = "";

// Create database object
$db = new StudentDatabase("localhost", "root", "password", "student_db");

// Fetch student data if editing
$student = [];
if ($editIndex) {
    $student = $db->getStudentById($editIndex);
}

// Close connection
$db->close();

// Populate form fields if editing
if (!empty($student)) {
    $image  = $student['image'];
    $name   = $student['name'];
    $email  = $student['email'];
    $digit  = $student['phone'];
    $age    = $student['dob'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Database</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2><?php echo $editIndex ? "Edit Student" : "Add Student"; ?></h2>

        <!-- Student Form -->
        <form action="contact_us.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="editIndex" value="<?php echo $editIndex; ?>">

            <fieldset>
                <legend>Student Information:</legend>

                <label><b>Profile:</b></label><br>
                <input type="file" name="image" accept="image/*" <?php echo $editIndex ? "" : "required"; ?>>
                <?php if ($editIndex && $image): ?>
                    <br>
                    <img src="images/<?php echo htmlspecialchars($image); ?>" width="100" height="100" style="margin-top:10px; border-radius:50%;">
                <?php endif; ?>
                <br><br>

                <label><b>Name:</b></label><br>
                <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required class="form-control" style="width:300px;"><br>

                <label><b>Email:</b></label><br>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required class="form-control" style="width:300px;"><br>

                <label><b>Phone:</b></label><br>
                <input type="text" name="digit" value="<?php echo htmlspecialchars($digit); ?>" required class="form-control" style="width:300px;"><br>

                <label><b>DOB:</b></label><br>
                <input type="date" name="age" value="<?php echo htmlspecialchars($age); ?>" class="form-control" style="width:300px;"><br>

                <input type="submit" name="submit" value="Save" class="btn btn-primary">
            </fieldset>
        </form>

        <br>
        <a href="contact_us.php" class="btn btn-info">View Students</a>
    </div>
</body>
</html>
