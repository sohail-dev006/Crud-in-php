<?php
require_once "StudentDatabase.php";
$db = new StudentDatabase("localhost", "root", "password", "student_db");


// ----------------------------
// Handle Add / Edit form submission
// ----------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit'])) {
    $editIndex = $_POST['editIndex'] ?? null;
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['digit'];
    $dob   = $_POST['age'];
    $image = "";

    // Image upload logic
    if (!empty($_FILES["image"]["name"])) {
        $targetDir = "images/";
        $image = basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);
    }

    // Insert or Update
    if ($editIndex) {
        $db->updateStudent($editIndex, $image, $name, $email, $phone, $dob);
    } else {
        $db->addStudent($image, $name, $email, $phone, $dob);
    }

    header("Location: contact_us.php");
    exit;
}

// ----------------------------
// Handle delete request
// ----------------------------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $db->deleteStudent($id);
    header("Location: contact_us.php");
    exit;
}

// ----------------------------
// Search and Sort logic
// ----------------------------
$keyword = $_GET['keyword'] ?? "";
$where = "";
if ($keyword !== "") {
    $safeKeyword = $db->conn->real_escape_string($keyword);
    $where = "WHERE name LIKE '%$safeKeyword%' OR email LIKE '%$safeKeyword%' OR phone LIKE '%$safeKeyword%'";
}

// Sorting logic
$sort = $_GET['sort'] ?? "id_desc";
switch ($sort) {
    case "name_asc": $orderBy = "ORDER BY name ASC"; break;
    case "name_desc": $orderBy = "ORDER BY name DESC"; break;
    case "phone_asc": $orderBy = "ORDER BY phone ASC"; break;
    case "phone_desc": $orderBy = "ORDER BY phone DESC"; break;
    case "dob_asc": $orderBy = "ORDER BY dob ASC"; break;
    case "dob_desc": $orderBy = "ORDER BY dob DESC"; break;
    default: $orderBy = "ORDER BY id DESC";
}

// ----------------------------
// Pagination logic
// ----------------------------
$page = $_GET['page'] ?? 1;
$limit = 5;
$offset = ($page - 1) * $limit;
$totalRecords = $db->getTotalRecords($where);
$totalPages = ceil($totalRecords / $limit);
$limitQuery = "LIMIT $offset, $limit";

// Fetch students
$students = $db->getStudents($where, $orderBy, $limitQuery);
$db->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2>Students List</h2>

    <!-- Search -->
    <form method="GET" action="contact_us.php" style="margin: 20px 0px; font-size: 16px;">
        <input type="text" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>" 
               placeholder="Search by Keyword" class="form-control" style="width:250px; display:inline-block;"
               onchange="if(!this.value) this.form.submit();">
        <button type="submit" class="btn btn-primary">Apply</button>
    </form>

    <!-- Sort -->
    <form method="GET" action="contact_us.php" style="margin: 10px 0px;">
        <label><b>Sort By:</b></label>
        <select name="sort" onchange="this.form.submit()" class="form-control" style="width:250px; display:inline-block;">
            <option value="id_desc" <?php echo ($sort=="id_desc")?"selected":""; ?>>Newest First</option>
            <option value="name_asc" <?php echo ($sort=="name_asc")?"selected":""; ?>>Name: A → Z</option>
            <option value="name_desc" <?php echo ($sort=="name_desc")?"selected":""; ?>>Name: Z → A</option>
            <option value="phone_asc" <?php echo ($sort=="phone_asc")?"selected":""; ?>>Phone: Smallest → Largest</option>
            <option value="phone_desc" <?php echo ($sort=="phone_desc")?"selected":""; ?>>Phone: Largest → Smallest</option>
            <option value="dob_asc" <?php echo ($sort=="dob_asc")?"selected":""; ?>>DOB: Earliest → Latest</option>
            <option value="dob_desc" <?php echo ($sort=="dob_desc")?"selected":""; ?>>DOB: Latest → Earliest</option>
        </select>
    </form>

    <!-- Student Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>DOB</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($students)): ?>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><img src="images/<?php echo htmlspecialchars($student['image']); ?>" width="50" height="50" style="border-radius:50%;"></td>
                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                    <td><?php echo htmlspecialchars($student['dob']); ?></td>
                    <td>
                        <a href="index.php?edit=<?php echo $student['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="contact_us.php?delete=<?php echo $student['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center">No records found</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                    <a href="?page=<?php echo $i; ?>&sort=<?php echo $sort; ?>&keyword=<?php echo urlencode($keyword); ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>

    <a href="index.php" class="btn btn-success">Add New Student</a>
</div>
</body>
</html>
