

<?php
session_start();
include "../connection.php";

$sql = "SELECT * FROM student";
$result = $conn->query($sql);
if(!$result){
    die("Query fallied" . $conn->error);

}


?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">
 
<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow">
  <div class="container-fluid">
    <!-- Brand/Logo -->
    <a class="navbar-brand fw-bold" href="dashboard.php">MyWebsite</a>

    <!-- Toggler (mobile view) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarContent" aria-controls="navbarContent" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="createuser.php">Add Student</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Features</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">project</a>
        </li>
      </ul>

    
<div class="container mt-1">
  <div class="card shadow p-1">
    <h3>Welcome, <?php echo $_SESSION['name']; ?> 👋</h3>
    <p>Your Role: <span class="badge bg-primary"><?php echo $_SESSION['role']; ?></span></p>
    
    
</div>
</div>
</div>
</div>
</nav>
<div class="d-grid mt-3" style="width: 200px; height: 50px;">
<?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a class="btn btn-warning btn-sm fw-bold fs-4" href="createuser.php">Add User</a>
<?php else: ?>
    <span class="text-muted">No Access</span>
<?php endif; ?>
</div>


    </form>
  </div>
<div class="container my-5">
    <h2 class="mb-4 text-center">Admin Dashboard - Student Record</h2>

    <div class="card shadow-lg p-4">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Roll No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>University</th>
                    <th>Semester</th>
                    <th>GPA</th>
                    <th>Profile Picture</th>
                      <th>Action</th>
                </tr>
            </thead>
            <tbody>
               <?php if ($result->num_rows > 0): ?>
                   <?php while($row = $result->fetch_assoc()): ?>
                       <tr>
                          <td><?= $row['id'] ?></td>
                          <td><?= $row['roll_no'] ?></td>
                          <td><?= $row['name'] ?></td>
                          <td><?= $row['email'] ?></td>
                          <td><?= $row['phone'] ?></td>
                          <td><?= $row['uni'] ?></td>
                          <td><?= $row['semester'] ?></td>
                          <td><?= $row['GPA'] ?></td>
                          <td>
                            <?php if($row['profile_picture']): ?>
                             <img src="<?= $row['profile_picture'] ?>" alt="Profile" width="60" height="60" class="rounded-circle">

                            <?php else: ?>
                              N/A
                            <?php endif; ?>
                          </td>
                        <td>
<?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <!-- Only admins can see these buttons -->
    <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Update</a>
    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
       onclick="return confirm('Are you sure?')">Delete</a>
<?php else: ?>
    <!-- Non-admin users see this -->
    <span class="text-muted">No Access</span>
<?php endif; ?>
</td>

                       </tr>
                   <?php endwhile; ?>
               <?php else: ?>
                   <tr>
                     <td colspan="9">No records found</td>
                   </tr>
               <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
