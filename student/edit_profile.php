<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("location:login.php");
    exit();
}

require "../db.php";

$msg = "";
$error = false;

$id = $_SESSION['id'];

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $semester = $_POST['semester'];
    $phone = $_POST['phone'];

    try {

        $sql = "UPDATE students SET name=?, email=?, department=?, semester=?, phone=? WHERE student_id=?";

        $conn = get_connection();

        $ps = $conn->prepare($sql);

        $ps->bind_param("sssisi", $name, $email, $department, $semester, $phone, $id);

        $res = $ps->execute();

        if ($res) {
            $msg = "Profile Updated Successfully";
            $error = false;

            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
        }

        $conn->close();

    } catch (mysqli_sql_exception $se) {

        $msg = "DB Error: " . $se->getMessage();
        $error = true;
    }
}

// Fetch existing student details

$sql = "SELECT * FROM students WHERE student_id=?";

$conn = get_connection();

$ps = $conn->prepare($sql);

$ps->bind_param("i", $id);

$ps->execute();

$rs = $ps->get_result();

$student = $rs->fetch_assoc();

$conn->close();

?>


<!DOCTYPE html>
<html lang="en">

<head>
    

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Student Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    
    
    <link href="bootStrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style_css/headerfooter.css">
</head>

<body>

    <div class="container mt-5">

        <div class="row">

            <div class="col-md-6 mx-auto">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white">

                        <h3>Edit Profile</h3>

                    </div>

                    <div class="card-body">

                        <?php if (strlen($msg) > 0) { ?>

                            <div class="alert alert-success">
                                <?php echo $msg; ?>
                            </div>

                        <?php } ?>

                        <form action="edit_profile.php" method="post">

                            <label>Name</label>

                            <input type="text" name="name"
                            value="<?php echo $student['name']; ?>"
                            class="form-control mb-3" required>

                            <label>Email</label>

                            <input type="email" name="email"
                            value="<?php echo $student['email']; ?>"
                            class="form-control mb-3" required>

                            <label>Department</label>

                            <select name="department" class="form-control mb-3" required>

                                <option value="MCA" <?php echo ($student['department'] == 'MCA') ? 'selected' : ''; ?>>MCA</option>

                                <option value="BCA" <?php echo ($student['department'] == 'BCA') ? 'selected' : ''; ?>>BCA</option>

                                <option value="B.Tech" <?php echo ($student['department'] == 'B.Tech') ? 'selected' : ''; ?>>B.Tech</option>

                            </select>

                            <label>Semester</label>

                            <select name="semester" class="form-control mb-3" required>

                                <?php for ($i = 1; $i <= 6; $i++) { ?>

                                    <option value="<?php echo $i; ?>"
                                    <?php echo ($student['semester'] == $i) ? 'selected' : ''; ?>>

                                        <?php echo $i; ?>

                                    </option>

                                <?php } ?>

                            </select>

                            <label>Phone Number</label>

                            <input type="text" name="phone"
                            value="<?php echo $student['phone']; ?>"
                            class="form-control mb-3" required>
<div class="d-flex gap-2">
                            <button type="submit" name="submit" class="btn btn-primary">
                                Update Profile
                            </button>
 <a href="change_password.php" class="btn btn-warning">
        Change Password
    </a>
                            <a href="profile.php" class="btn btn-secondary">
                                Cancel
                            </a>
</div>
                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>


</html>