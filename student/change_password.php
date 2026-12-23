<?php

session_start();

if (!isset($_SESSION['id'])) {
    header("location:login.php");
    exit();
}

require "../db.php";

$msg = "";
$error = false;

if (isset($_POST['submit'])) {

    $email = $_POST['email'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    try {

        $conn = get_connection();

        // Check student email and current password

        $sql = "SELECT * FROM students WHERE email=? AND password=?";

        $ps = $conn->prepare($sql);

        $ps->bind_param("ss", $email, $current_password);

        $ps->execute();

        $rs = $ps->get_result();

        if ($rs->num_rows > 0) {

            if ($new_password == $confirm_password) {

                // Update student password

                $sql = "UPDATE students SET password=? WHERE email=?";

                $ps = $conn->prepare($sql);

                $ps->bind_param("ss", $new_password, $email);

                $res = $ps->execute();

                if ($res) {
                    $msg = "Password Updated Successfully";
                    $error = false;
                }

            } else {

                $msg = "New Password and Confirm Password do not match.";
                $error = true;

            }

        } else {

            $msg = "Invalid Email or Current Password.";
            $error = true;

        }

        $conn->close();

    } catch (mysqli_sql_exception $se) {

        $msg = "DB Error: " . $se->getMessage();
        $error = true;

    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Change Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <div class="container mt-5">

        <div class="row">

            <div class="col-md-6 mx-auto">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white">

                        <h3>Change Password</h3>

                    </div>

                    <div class="card-body">

                        <?php if ($msg != "") { ?>

                            <div class="alert <?php echo $error ? 'alert-danger' : 'alert-success'; ?>">

                                <?php echo $msg; ?>

                            </div>

                        <?php } ?>

                        <form action="change_password.php" method="post">

                            <label class="form-label">Student Email</label>

                            <input type="email" name="email"
                            class="form-control mb-3"
                            placeholder="Enter Student Email" required>

                            <label class="form-label">Current Password</label>

                            <input type="password" name="current_password"
                            class="form-control mb-3"
                            placeholder="Enter Current Password" required>

                            <label class="form-label">New Password</label>

                            <input type="password" name="new_password"
                            class="form-control mb-3"
                            placeholder="Enter New Password" required>

                            <label class="form-label">Confirm New Password</label>

                            <input type="password" name="confirm_password"
                            class="form-control mb-3"
                            placeholder="Confirm New Password" required>

                            <button type="submit" name="submit" class="btn btn-primary">

                                Update Password

                            </button>

                            <a href="edit_profile.php" class="btn btn-secondary">

                                Back

                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>