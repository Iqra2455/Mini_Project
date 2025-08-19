<?php
session_start();
include "../connection.php";

// Admin role check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied! Sirf Admin update/delete kar sakta hai.");
}

// GET id se record fetch karna
if (!isset($_GET['id'])) {
    die("ID missing!");
}

$id = $_GET['id'];

// Fetch student record
$sql = "SELECT * FROM student WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die("Student not found!");
}

// Update record
if (isset($_POST['update'])) {
    $roll     = $_POST['roll_no'];
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $uni      = $_POST['uni'];
    $semester = $_POST['semester'];
    $GPA      = $_POST['GPA'];

    // Start building the update query
    $updateFields = "roll_no='$roll', name='$name', email='$email', phone='$phone', uni='$uni', semester='$semester', GPA='$GPA'";

    // Check if a new image is uploaded
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $imageName = $_FILES['image']['name'];
        $imageTmp  = $_FILES['image']['tmp_name'];
        $imagePath = 'uploads/'.$imageName; 
        move_uploaded_file($imageTmp, $imagePath);

        $updateFields .= ", profile_picture='$imagePath'"; // include image in update
    }

    // Execute the update query
    $updateSql = "UPDATE student SET $updateFields WHERE id=$id";

    if ($conn->query($updateSql) === TRUE) {
        echo "<script>alert('Record Updated Successfully!'); window.location='dashboard.php';</script>";
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #0d6efd, #6f42c1);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card {
    border-radius: 15px;
}
.form-control:focus {
    box-shadow: 0 0 5px rgba(13,110,253,.5);
    border-color: #0d6efd;
}
.btn-primary {
    border-radius: 50px;
    font-weight: bold;
    padding: 10px 20px;
}
img.rounded-circle {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
}
</style>
</head>
<body>
  

<div class="container mt-4" >
<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow-lg p-4" style="width: 900px;">
    <h3 class="text-center mb-4 text-primary">Update Student</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">
      <div class="row g-3">
        <div class="col-md-6">
          <input type="text" name="roll_no" class="form-control mb-3" placeholder="Roll No" value="<?= $row['roll_no'] ?>" required>
          <input type="text" name="name" class="form-control mb-3" placeholder="Name" value="<?= $row['name'] ?>" required>
          <input type="email" name="email" class="form-control mb-3" placeholder="Email" value="<?= $row['email'] ?>" required>
          <input type="text" name="phone" class="form-control mb-3" placeholder="Phone" value="<?= $row['phone'] ?>" required>
        </div>
        <div class="col-md-6">
          <input type="text" name="uni" class="form-control mb-3" placeholder="University" value="<?= $row['uni'] ?>" required>
          <input type="text" name="semester" class="form-control mb-3" placeholder="Semester" value="<?= $row['semester'] ?>" required>
          <input type="text" name="GPA" class="form-control mb-3" placeholder="GPA" value="<?= $row['GPA'] ?>" required>
        </div>
      </div>

      <div class="mb-3 text-center">
        <?php if(!empty($row['profile_picture'])): ?>
            <img src="<?= $row['profile_picture'] ?>" alt="Student Image" class="rounded-circle">
        <?php else: ?>
            <p>No image uploaded</p>
        <?php endif; ?>
      </div>

      <div class="mb-3">
        <label for="image" class="form-label">Upload New Image</label>
        <input type="file" name="image" class="form-control">
      </div>

      <div class="d-grid mt-3">
        <button type="submit" name="update" class="btn btn-primary btn-lg">Update</button>
        <br>
         <a class="btn btn-primary btn-sm" href="dashboard.php">Go Back to Admin Dashboard</a>
      </div>
    </form>
  </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
