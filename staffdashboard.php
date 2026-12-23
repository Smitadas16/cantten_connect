
<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header("Location: stafflogin.php");
    exit();
}

require_once "db.php";
$conn = get_connection();

$staff_id = $_SESSION['staff_id'];

$sql = "SELECT name FROM staff WHERE id = ?";
$ps = $conn->prepare($sql);
$ps->bind_param("i", $staff_id);
$ps->execute();
$result = $ps->get_result();
$staff = $result->fetch_assoc();

$staff_name = $staff['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Staff Dashboard | Canteen Connect</title>

    <link rel="stylesheet" href="bootStrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style_css/headerfooter.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: #1b2533;
            padding: 15px;
        }

        .navbar-brand {
            color: white !important;
            font-size: 22px;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: #ffae42 !important;
        }

        .nav-link {
            color: white !important;
        }

        .nav-link:hover {
            color: #ffae42 !important;
        }

        .dashboard {
            flex: 1;
            padding: 35px 15px;
        }

        .welcome-box {
            background: #172b4d;
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .welcome-box p {
            color: #dce3ed;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            height: 100%;
        }

        .stat-icon {
            font-size: 32px;
            color: #f28c28;
        }

        .stat-card h5 {
            margin-top: 15px;
            font-weight: bold;
        }

        .feature-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            height: 100%;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 45px;
            color: #f28c28;
            margin-bottom: 15px;
        }

        .btn-orange {
            background-color: #f28c28;
            color: white;
            border: none;
        }

        .btn-orange:hover {
            background-color: #d97706;
            color: white;
        }

        .leave-link {
            color: #172b4d;
            text-decoration: none;
        }

        .leave-link:hover {
            color: #f28c28;
        }

        .section-heading {
            color: #172b4d;
            font-weight: bold;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="staffdashboard.php">
            Canteen Connect | Staff
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a href="staffdashboard.php" class="nav-link">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a href="applyleave.php" class="nav-link">
                        Leave
                    </a>
                </li>

                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <a href="logout.php" class="btn btn-orange">
                        Logout
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<!-- Dashboard -->
<div class="container dashboard">

    <!-- Welcome -->
    <div class="welcome-box">
        <h2>
            Welcome, <?php echo htmlspecialchars($staff_name); ?>!
        </h2>

        <p class="mb-0">
            Manage your assigned food orders and keep track of preparation.
        </p>
    </div>

    <!-- Statistics -->
    <h4 class="section-heading mb-4">Dashboard Overview</h4>

    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-receipt stat-icon"></i>
                <h5>Assigned Orders</h5>
                <p class="text-muted mb-0">
                    View all orders assigned to you.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-hourglass-split stat-icon"></i>
                <h5>Pending Orders</h5>
                <p class="text-muted mb-0">
                    Orders waiting for preparation.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <i class="bi bi-check-circle stat-icon"></i>
                <h5>Completed Orders</h5>
                <p class="text-muted mb-0">
                    Orders completed by you.
                </p>
            </div>
        </div>

    </div>

    <!-- Main Feature -->
    <h4 class="section-heading mb-4">Order Management</h4>

    <div class="row g-4">

        <div class="col-md-8">
            <div class="feature-card">

                <i class="bi bi-clipboard-check feature-icon"></i>

                <h4>Manage Food Orders</h4>

                <p class="text-muted">
                    View the food orders assigned by the Admin.
                    Update the preparation status and manage your daily tasks.
                </p>

                <a href="stafforder.php" class="btn btn-orange mt-2">
                    <i class="bi bi-arrow-right-circle"></i>
                    View Assigned Orders
                </a>

            </div>
        </div>

        <!-- Additional Leave Feature -->
        <div class="col-md-4">
            <div class="feature-card">

                <i class="bi bi-calendar2-plus feature-icon"></i>

                <h5>Staff Leave</h5>

                <p class="text-muted">
                    Apply for leave and check your application status.
                </p>

                <a href="applyleave.php" class="leave-link">
                    Apply for Leave <i class="bi bi-arrow-right"></i>
                </a>

                <hr>

                <a href="viewleavestatus.php" class="leave-link">
                    View Leave Status <i class="bi bi-arrow-right"></i>
                </a>

            </div>
        </div>

    </div>

</div>

<?php require "footer.php"; ?>

<script src="bootStrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
