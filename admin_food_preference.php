
<?php
session_start();
require "db.php";

//Admin session verification
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login_frontend.php");
    exit();
}

$conn = get_connection();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Food Preferences | Admin</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootStrap/css/bootstrap.min.css">

    <!-- Header Footer CSS -->
    <link rel="stylesheet" href="style_css/headerfooter.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        html, body {
            min-height: 100%;
            margin: 0;
        }

        body {
            background: #f5f6fa;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar {
            background-color: #1b2533;
            padding: 15px;
        }

        .navbar-brand {
            color: white !important;
            font-size: 22px;
            font-weight: bold;
        }

        .nav-link {
            color: white !important;
        }

        .nav-link:hover {
            color: #ffae42 !important;
        }

        /* Main content */
        .main-container {
            padding: 40px;
            flex: 1;
        }

        .page-header {
            margin-bottom: 35px;
        }

        .page-header h2 {
            color: #172b4d;
            font-weight: 700;
        }

        .page-header p {
            color: #777;
            margin-top: 8px;
        }

        /* Preference Cards */
        .preference-card {
            background: white;
            border-radius: 14px;
            padding: 35px 25px;
            text-align: center;
            height: 100%;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            transition: 0.3s;
            border: 1px solid #eee;
        }

        .preference-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.12);
        }

        .icon-box {
            width: 75px;
            height: 75px;
            background: #fff0dc;
            color: #f28c28;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            font-size: 32px;
        }

        .preference-card h4 {
            color: #172b4d;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .preference-card p {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .view-btn {
            background: #172b4d;
            color: white;
            padding: 10px 25px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .view-btn:hover {
            background: #f28c28;
            color: white;
        }

        /* Assign button */
        .assign-btn {
            background: #f28c28;
            color: white;
            padding: 11px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
        }

        .assign-btn:hover {
            background: #d97613;
            color: white;
        }

        @media(max-width: 768px) {

            .main-container {
                padding: 20px 15px;
            }

            .page-header {
                display: flex;
                flex-direction: column;
                gap: 18px;
                align-items: flex-start;
            }

        }

    </style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="admindashboard.php">
            Canteen Connect
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#adminNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">

            <div class="navbar-nav ms-auto align-items-lg-center">

                <a href="admindashboard.php" class="nav-link">
                    Home
                </a>

                <a href="adminlogout.php" class="btn btn-warning ms-lg-3">
                    Logout
                </a>

            </div>

        </div>

    </div>

</nav>


<!-- Main Content -->
<div class="container-fluid main-container">

    <!-- Page Heading -->
    <div class="page-header">

        <div>
            <h2>
                <i class="bi bi-clipboard2-check-fill"></i>
                Food Preferences
            </h2>

            <p>
                View food preferences submitted by students and teachers.
            </p>
        </div>

        <!-- Assign Food to Staff Button -->
        <a href="assignfood_staff_byadmin.php" class="assign-btn">

            <i class="bi bi-person-check-fill"></i>
            Assign Food to Staff

        </a>

    </div>


    <!-- Preference Cards -->
    <div class="row g-4">

        <!-- Student Preference Card -->
        <div class="col-md-6">

            <div class="preference-card">

                <div class="icon-box">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>

                <h4>Student Preference</h4>

                <p>
                    View all food preferences submitted by students.
                    Check their selected food items, meal types and quantities.
                </p>

                <a href="display_student_food_preference.php" class="view-btn">

                    <i class="bi bi-eye-fill"></i>
                    View Student Preferences

                </a>

            </div>

        </div>


        <!-- Teacher Preference Card -->
        <div class="col-md-6">

            <div class="preference-card">

                <div class="icon-box">
                    <i class="bi bi-person-workspace"></i>
                </div>

                <h4>Teacher Preference</h4>

                <p>
                    View all food preferences submitted by teachers.
                    Check their selected food items, meal types and quantities.
                </p>

                <a href="display_teacher_food_preference.php" class="view-btn">

                    <i class="bi bi-eye-fill"></i>
                    View Teacher Preferences

                </a>

            </div>

        </div>

    </div>

</div>


<!-- Footer -->
<?php require "footer.php"; ?>


<script src="bootStrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
