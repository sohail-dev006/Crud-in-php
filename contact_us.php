<?php
error_reporting(E_ALL);
session_start();

$servername = "localhost";
$username   = "root";  
$password   = "password";
$dbname     = "student_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ----------------------------
// Handle form submission
// ----------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $digit = $_POST['digit'];
    $age   = $_POST['age'];
    $editIndex = $_POST['editIndex'];

    // ✅ Handle image upload
    $imageName = "";
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . "_" . str_replace(' ', '', basename($_FILES['image']['name']));
        $folder = "./images/" . $imageName;
        move_uploaded_file($_FILES["image"]["tmp_name"], $folder);
    }

    if ($editIndex !== "") {
        if ($imageName) {
            $sql = "UPDATE students 
                    SET image='$imageName', name='$name', email='$email', phone='$digit', dob='$age' 
                    WHERE id=$editIndex";
        } else {
            $sql = "UPDATE students 
                    SET name='$name', email='$email', phone='$digit', dob='$age' 
                    WHERE id=$editIndex";
        }
    } else {
        $sql = "INSERT INTO students (image, name, email, phone, dob) 
                VALUES ('$imageName','$name','$email','$digit','$age')";
    }

    $conn->query($sql);
    header("Location: contact_us.php");
    exit;
}

// ----------------------------
// Handle delete action
// ----------------------------
if (isset($_GET['delete'])) {
    $deleteIndex = $_GET['delete'];

    $res = $conn->query("SELECT image FROM students WHERE id=$deleteIndex");
    if ($res && $res->num_rows > 0) {
        $img = $res->fetch_assoc()['image'];
        if ($img && file_exists("images/$img")) {
            @unlink("images/$img");
        }
    }

    $conn->query("DELETE FROM students WHERE id=$deleteIndex");
    header("Location: contact_us.php");
    exit;
}

// ----------------------------
// Sorting logic
// ----------------------------
$sort = $_GET['sort'] ?? "id_desc";
$orderBy = "ORDER BY id DESC"; 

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
// Search logic
// ----------------------------
$keyword = $_GET['keyword'] ?? "";
$where = "";
if (!empty($keyword)) {
    $keyword = $conn->real_escape_string($keyword);
    $where = "WHERE name LIKE '%$keyword%' OR email LIKE '%$keyword%' OR phone LIKE '%$keyword%' OR dob LIKE '%$keyword%'";
}

// ----------------------------
// Pagination logic
// ----------------------------
$limit = $_GET['limit'] ?? 5; // default 5
$page  = $_GET['page'] ?? 1;
$page  = max(1, (int)$page);

if ($limit === "all") {
    $limitQuery = "";
} else {
    $limit = (int)$limit;
    $offset = ($page - 1) * $limit;
    $limitQuery = "LIMIT $offset, $limit";
}

// Count total records
$countResult = $conn->query("SELECT COUNT(*) as total FROM students $where");
$totalRecords = $countResult->fetch_assoc()['total'];
$totalPages = ($limit === "all") ? 1 : ceil($totalRecords / $limit);

// Fetch records
$sql = "SELECT * FROM students $where $orderBy $limitQuery";
$result = $conn->query($sql);
$students = [];
if ($result && $result->num_rows > 0) {
    $students = $result->fetch_all(MYSQLI_ASSOC);
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Database</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2>Student Records</h2>
    <form method="GET" action="contact_us.php" style="margin: 20px 0px; font-size: 16px;">
        <label><b>Sort By:</b></label>
        <select name="sort" onchange="this.form.submit()" class="form-control" style="width:200px; display:inline-block;">
            <option value="id_desc" <?php echo ($sort=="id_desc")?"selected":""; ?>>Newest First</option>
            <option value="name_asc" <?php echo ($sort=="name_asc")?"selected":""; ?>>Name: A → Z</option>
            <option value="name_desc" <?php echo ($sort=="name_desc")?"selected":""; ?>>Name: Z → A</option>
            <option value="phone_asc" <?php echo ($sort=="phone_asc")?"selected":""; ?>>Phone: Smallest → Largest</option>
            <option value="phone_desc" <?php echo ($sort=="phone_desc")?"selected":""; ?>>Phone: Largest → Smallest</option>
            <option value="dob_asc" <?php echo ($sort=="dob_asc")?"selected":""; ?>>DOB: Earliest → Latest</option>
            <option value="dob_desc" <?php echo ($sort=="dob_desc")?"selected":""; ?>>DOB: Latest → Earliest</option>
        </select>

        &nbsp;&nbsp;
        <label><b>Search:</b></label>
        <input type="text" name="keyword" 
               value="<?php echo htmlspecialchars($keyword); ?>" 
               placeholder="Search by Keyword" 
               class="form-control" 
               style="width:200px; display:inline-block;"
               oninput="if(this.value===''){ this.form.submit(); }">

        <button type="submit" class="btn btn-info">Apply</button>

        &nbsp;&nbsp;
        <label><b>Show:</b></label>
        <select name="limit" onchange="this.form.submit()" class="form-control" style="width:100px; display:inline-block;">
            <option value="5" <?php echo ($limit==5)?"selected":""; ?>>5</option>
            <option value="10" <?php echo ($limit==10)?"selected":""; ?>>10</option>
            <option value="15" <?php echo ($limit==15)?"selected":""; ?>>15</option>
            <option value="20" <?php echo ($limit==20)?"selected":""; ?>>20</option>
            <option value="25" <?php echo ($limit==25)?"selected":""; ?>>25</option>
            <option value="all" <?php echo ($limit==="all")?"selected":""; ?>>All</option>
        </select>
    </form>

    <!-- Student Table -->
    <table class="table table-bordered">
        <thead>
            <tr class="bg-danger">
                <th>ID</th>
                <th>Profile</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>DOB</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($students)): ?>
            <?php foreach ($students as $row): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="http://localhost/firstproject/images/<?php echo $row['image']; ?>" 
                                 width="60" height="60" style="border-radius:50%">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['dob']); ?></td>
                    <td>
                        <a href="index.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="contact_us.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No student data found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <!-- Pagination Links -->
    <?php if ($totalPages > 1): ?>
    <nav>
        <ul class="pagination">
            <?php if ($page > 1): ?>
                <li><a href="?page=<?php echo $page-1; ?>&sort=<?php echo $sort; ?>&keyword=<?php echo urlencode($keyword); ?>&limit=<?php echo $limit; ?>">« Prev</a></li>
            <?php endif; ?>

            <?php for ($i=1; $i <= $totalPages; $i++): ?>
                <li class="<?php echo ($i==$page) ? 'active' : ''; ?>">
                    <a href="?page=<?php echo $i; ?>&sort=<?php echo $sort; ?>&keyword=<?php echo urlencode($keyword); ?>&limit=<?php echo $limit; ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <li><a href="?page=<?php echo $page+1; ?>&sort=<?php echo $sort; ?>&keyword=<?php echo urlencode($keyword); ?>&limit=<?php echo $limit; ?>">Next »</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>

    <a href="index.php" class="btn btn-primary">Add New</a>
</div>
</body>
</html>
