<?php
session_start();
include "connection.php"; // mysqli connection

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $roll_no  = $_POST["roll_no"];
    $password = $_POST["password"];

    // Prepare and execute query using mysqli
    $sql = "SELECT * FROM user_regiser WHERE roll_no='$roll_no'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);

        // Verify password
        if(password_verify($password, $user["password"])){
            $_SESSION["student_id"] = $user["id"];
            $_SESSION["name"]       = $user["name"];
            $_SESSION["role"]       = $user["role"];

            if($user["role"] === "admin"){
                header("Location: Admin/dashboard.php");
                exit;
            } else {
                header("Location: Admin/dashboard.php");
                exit;
            }
        } else {
            echo "❌ Invalid Password";
        }
    } else {
        echo "❌ Roll Number not found";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body class="bg-light" >
    
<div class="container d-flex justify-content-center align-items-center min-vh-100" >
    <div class="card shadow-lg p-4" style="width: 400px;" >

    <h3 class="text-center mb-4" >Login</h3>
  

<form method="post">
    <div class="mb-3" >
        <label for="roll_no" class="form-label" >Roll No</label>
         <input type="text" class="form-control" name="roll_no" required>
    </div>

    <div class="mb-3" >
        <label for="password" class="form-label" >Password</label>
         <input type="password" class="form-control" name="password" required><br>
    </div>

   <button type="submit" class="btn btn-primary w-100">Login</button>
 <div class="text-center mt-3">
  <p>Not registered yet? 
    <a href="register.php" class="btn btn-link">Click here</a>
  </p>
</div>

</form>
  </div>
</div>



</body>
</html>