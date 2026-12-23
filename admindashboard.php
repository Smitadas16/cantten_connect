
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | Canteen Connect</title>

    <link href="bootStrap/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="style_css/headerfooter.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        html, body {
            min-height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f5f6fa;
        }

        .dashboard {
            flex: 1;
        }

        /* Navbar */
        .navbar {
            background-color: #172b4d;
            padding: 16px 0;
        }

        .navbar-brand {
            color: white;
            font-size: 21px;
            font-weight: bold;
        }

        .admin-text {
            color: #f28c28;
            font-size: 16px;
        }

        .nav-link {
            color: #ffffff !important;
            font-size: 15px;
        }

        .nav-link:hover {
            color: #f28c28 !important;
        }

        .logout-btn {
            background-color: #f28c28;
            color: white !important;
            padding: 7px 18px;
            border-radius: 6px;
            border: none;
        }

        .logout-btn:hover {
            background-color: #d97706;
            color: white !important;
        }

        /* Dashboard */
        .dashboard {
            margin-top: 55px;
            margin-bottom: 60px;
        }

        .welcome-section {
            margin-bottom: 35px;
        }

        .welcome {
            color: #172b4d;
            font-size: 30px;
            font-weight: bold;
        }

        .welcome-section p {
            color: #6c757d;
            font-size: 16px;
            margin-top: 8px;
        }

        /* Cards */
        .menu-card {
            background-color: white;
            border: none;
            border-radius: 12px;
            padding: 15px;
            min-height: 230px;
            transition: 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.10) !important;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            background-color: #eef2f8;
            color: #172b4d;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .menu-card h4 {
            color: #172b4d;
            font-weight: bold;
            font-size: 21px;
        }

        .menu-card p {
            color: #6c757d;
            font-size: 15px;
            line-height: 1.6;
            margin-top: 10px;
        }

        /* Existing Buttons */
        .btn-add {
            background-color: #f28c28;
            color: white;
            padding: 9px 22px;
            border-radius: 6px;
            border: none;
        }

        .btn-add:hover {
            background-color: #d97706;
            color: white;
        }

        .btn-view {
            background-color: #172b4d;
            color: white;
            padding: 9px 22px;
            border-radius: 6px;
        }

        .btn-view:hover {
            background-color: #243f68;
            color: white;
        }

        /* Assign Food Button */
        .assign-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn-assign {
            background-color: #198754;
            color: white;
            padding: 11px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-assign:hover {
            background-color: #146c43;
            color: white;
        }

        @media (max-width: 576px) {

            .dashboard {
                margin-top: 35px;
            }

            .welcome {
                font-size: 25px;
            }

            .navbar-brand {
                font-size: 18px;
            }

            .assign-section {
                justify-content: flex-start;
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
                <span class="admin-text">| Admin</span>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link active" href="admindashboard.php">
                            Home
                        </a>
                    </li>

                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a href="staffleave_byadmin.php" class="btn btn-warning">
                            Manage Staff Leave
                        </a>
                    </li>

                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn logout-btn" href="adminlogout.php">
                            Logout
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- Dashboard Content -->
    <div class="container dashboard">

        <div class="welcome-section">

            <h2 class="welcome">Welcome, Admin!</h2>

            <p>
                Manage your canteen food menu easily from your dashboard.
            </p>

        </div>


        <div class="row g-4">

            <!-- Add Menu Card -->
            <div class="col-md-4">

                <div class="card menu-card shadow-sm h-100">

                    <div class="card-body">

                        <div class="card-icon">
                            <i class="bi bi-plus-lg"></i>
                        </div>

                        <h4>Add Food Menu</h4>

                        <p>
                            Add new food items with their name, meal category,
                            description, price and menu date.
                        </p>

                        <a href="addmenu.php" class="btn btn-add">
                            Add Menu
                        </a>

                    </div>

                </div>

            </div>


            <!-- View Menu Card -->
            <div class="col-md-4">

                <div class="card menu-card shadow-sm h-100">

                    <div class="card-body">

                        <div class="card-icon">
                            <i class="bi bi-list-ul"></i>
                        </div>

                        <h4>View Food Menu</h4>

                        <p>
                            View and manage all the food items added
                            to the canteen database.
                        </p>

                        <a href="viewmenu.php" class="btn btn-view">
                            View Menu
                        </a>

                    </div>

                </div>

            </div>


            <!-- Food Preferences Card -->
            <div class="col-md-4">

                <div class="card menu-card shadow-sm h-100">

                    <div class="card-body">

                        <div class="card-icon">
                            <i class="bi bi-person-check"></i>
                        </div>

                        <h4>View Food Preferences</h4>

                        <p>
                            View food preferences of students and teachers
                            and check their selected food items.
                        </p>

                        <a href="admin_food_preference.php" class="btn btn-primary">
                            Food Preferences
                        </a>

                    </div>

                </div>

            </div>

        </div>


        <!-- Assign Food to Staff Button -->
        <div class="assign-section">

            <a href="assignfood_staff_byadmin.php" class="btn btn-success">

                <i class="bi bi-person-check-fill"></i>
                Assign Food to Staff
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

    </div>


    <!-- Footer -->
    <?php require "footer.php"; ?>


    <script src="bootStrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
