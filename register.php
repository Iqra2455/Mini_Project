<?php
include "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll     = $_POST['roll_no'];
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    // Password hashing
    $password = password_hash($password, PASSWORD_BCRYPT);

   
    $sql = "INSERT INTO user_regiser (roll_no, name, email, password, role) 
            VALUES ('$roll', '$name', '$email', '$password', '$role')";

    if(mysqli_query($conn, $sql)){
      header("Location: login.php");
    } else {
        echo "<div class='alert alert-danger'>❌ Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center min-vh-100 " >
    <div class="card shadow-lg p-4 s" style="width: 500px;" >
    

<h2 class="text-center mb-4">Register</h2>

<form method="post">
 
    <div class="mb-3  ">
        <label for="Name" class="form-label" >Name</label>
        <input type="text" cllass="form-control"  name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label" >Roll No</label>
        <input type="text" name="roll_no" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label" >Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label" >Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label" >Role</label>
        <select name="role" class="form-select">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
    </form>
     </div>
</div>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
