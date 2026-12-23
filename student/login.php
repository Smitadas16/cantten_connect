<?php

session_start();

include_once("../db.php");

$msg = "";

if (isset($_POST['submit'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    try {

        $conn = get_connection();

        $sql = "SELECT * FROM students WHERE email=? AND password=?";

        $ps = $conn->prepare($sql);

        $ps->bind_param("ss", $email, $password);

        $ps->execute();

        $rs = $ps->get_result();

        if ($rs->num_rows > 0) {

            $student = $rs->fetch_assoc();

            $_SESSION['id'] = $student['student_id'];
            $_SESSION['name'] = $student['name'];
            $_SESSION['email'] = $student['email'];

            header("location:dashboard.php");
            exit();

        } else {

            $msg = "Invalid Email or Password";

        }

    } catch (mysqli_sql_exception $se) {

        $msg = "Login Error: " . $se->getMessage();

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Login - CanteenConnect</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="login.css">

</head>

<body>

<nav class="navbar navbar-dark login-navbar">

    <div class="container">

        <a class="navbar-brand" href="login.php">
            CanteenConnect
        </a>

        <a href="register.php" class="btn register-btn">
            Register
        </a>

    </div>

</nav>


<div class="login-container">

    <div class="login-card">

        <div class="login-header">

            <h3>Student Login</h3>

            <p>Welcome back! Login to your account.</p>

        </div>


        <div class="login-body">

            <?php
            if ($msg != "") {
                echo "<div class='alert alert-danger'>$msg</div>";
            }
            ?>


            <form action="login.php" method="POST">

                <div class="mb-4">

                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        required
                    >

                </div>


                <div class="mb-4">

                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >

                </div>


                <div class="d-grid">

                    <button type="submit" name="submit" class="btn login-btn">
                        Login
                    </button>

                </div>

            </form>


            <div class="register-section">

                Don't have an account?

                <a href="register.php">Register Here</a><br><br>
                
                <a href="../index.php"><-- Back to Home</a>
               


            </div>

        </div>

    </div>

</div>

</body>

</html>