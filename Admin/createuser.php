



<?php
include "../connection.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll     = $_POST['roll_no'];
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $uni      = $_POST['uni'];
    $semester = $_POST['semester'];
    $GPA      = $_POST['GPA'];
  

      // ✅ File Upload Handling
    $profilePic = null;
    if (!empty($_FILES["profile_picture"]["name"])) {
        $targetDir = "uploads/";  
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["profile_picture"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $targetFile)) {
            $profilePic = $fileName; // sirf file ka naam DB me save hoga
        }
    }

    // ✅ SQL Insert Query (mysqli)
    $sql = "INSERT INTO student (roll_no, name, email, phone, uni, semester, GPA, profile_picture) 
            VALUES ('$roll', '$name', '$email', '$phone', '$uni', '$semester', '$GPA', '$profilePic')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Student added successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
   






<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create User</title>
  <!-- Bootstrap CSS -->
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
      border-radius: 20px;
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
  </style>
</head>





<body class="bg-dark">




<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card shadow-lg p-4" style="width: 800px;">
    <h3 class="text-center mb-4 text-primary">Student Registration</h3>
    <form method="POST" enctype="multipart/form-data">
      <div class="row g-3">
        <!-- Left Side -->
        <div class="col-md-6">
          <div class="mb-3">
            <label class="form-label">Roll No</label>
            <input type="text" name="roll_no" class="form-control" placeholder="Enter Roll No">
          </div>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter Name">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter Email">
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" placeholder="Enter Phone">
          </div>
        </div>

        <!-- Right Side -->
        <div class="col-md-6">
          <div class="mb-3">
            <label class="form-label">University</label>
            <input type="text" name="uni" class="form-control" placeholder="Enter University">
          </div>
          <div class="mb-3">
            <label class="form-label">Semester</label>
            <input type="text" name="semester" class="form-control" placeholder="Enter Semester">
          </div>
          <div class="mb-3">
            <label class="form-label">GPA</label>
            <input type="text" name="GPA" class="form-control" placeholder="Enter GPA">
          </div>
          <div class="mb-3">
            <label class="form-label">Profile Picture</label>
            <input type="file" name="profile_picture" class="form-control">
          </div>
        </div>
      </div>

      <!-- Submit Button -->
      <div class="d-grid mt-3">
        <button type="submit" class="btn btn-primary btn-lg">Submit</button>
        <br>
        <a class="btn btn-primary btn-sm" href="dashboard.php">Go Back to Admin Dashboard</a>
      </div>
    </form>
  </div>

    </form>
  </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


