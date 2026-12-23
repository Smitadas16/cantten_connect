<?php
session_start();
require"../db.php";
if (!isset($_SESSION['id'])) {
    header("location:login.php");
    exit();
}



$conn = get_connection();

$id = $_SESSION['id'];

$sql = "SELECT * FROM students WHERE student_id=?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $id);
$ps->execute();

$rs = $ps->get_result();
$student = $rs->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
         
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3>Student Profile</h3>
        </div>

        <div class="card-body">
            <p><b>Student ID:</b> <?php echo $student['student_id']; ?></p>
            <p><b>Name:</b> <?php echo $student['name']; ?></p>
            <p><b>SIC:</b> <?php echo $student['sic']; ?></p>
            <p><b>Email:</b> <?php echo $student['email']; ?></p>
            <p><b>Department:</b> <?php echo $student['department']; ?></p>
            <p><b>Semester:</b> <?php echo $student['semester']; ?></p>
            <p><b>Phone:</b> <?php echo $student['phone']; ?></p>

<a href="edit_profile.php" class="btn btn-primary">
    Edit Profile
</a>

<a href="dashboard.php" class="btn btn-secondary">
    Back to Dashboard
</a>       
        </div>
    </div>
</div>

</body>
</html>