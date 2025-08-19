<?php
session_start();
include "../connection.php"; // yahan $conn defined hai

// ✅ Admin access check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied!");
}

// ✅ Delete student
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // simple mysqli query
    $sql = "DELETE FROM student WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Record Deleted Successfully!');window.location='dashboard.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "No ID specified!";
}
?>
