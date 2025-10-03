<?php
session_start();

// Check if editing an existing student
$editIndex = $_GET['edit'] ?? null;
$image = $name = $email = $digit = $age = "";

$servername = "localhost";
$username   = "root";
$password   = "password";  // change if needed
$dbname     = "student_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$student = [];
if ($editIndex) {
    $result = $conn->query("SELECT * FROM students WHERE id = $editIndex");
    if ($result && $result->num_rows > 0) {
        $student = $result->fetch_assoc();
    }
}

$conn->close();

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
        <form action="contact_us.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="editIndex" value="<?php echo $editIndex; ?>">

            <fieldset>
                <legend>Student Information:</legend>

                Profile:<br>
                <input type="file" name="image" accept="image/*" <?php echo $editIndex ? "" : "required"; ?>> 
                <?php if ($editIndex && $image): ?>
                    <br>
                    <img src="images/<?php echo $image; ?>" width="100" height="100" style="margin-top:10px; border-radius:50%;">
                <?php endif; ?>
                <br><br>

                Name:<br>
                <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required> <br><br>

                Email:<br>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>

                Phone:<br>
                <input type="text" name="digit" value="<?php echo htmlspecialchars($digit); ?>" required> <br><br>

                DOB:<br>
                <input type="date" name="age" value="<?php echo htmlspecialchars($age); ?>"> <br><br>

                <input type="submit" name="submit" value="Save" class="btn btn-primary">
            </fieldset>
        </form>
        <br>
        <a href="contact_us.php" class="btn btn-info">View Students</a>
    </div>
</body>
</html>
