
<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header("Location: stafflogin.php");
    exit();
}

require_once "db.php";
$conn = get_connection();

$staff_id = $_SESSION['staff_id'];

$sql = "SELECT * FROM staff_leave
        WHERE staff_id = ?
        ORDER BY applied_date DESC";

$ps = $conn->prepare($sql);
$ps->bind_param("i", $staff_id);
$ps->execute();

$result = $ps->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Leave Status | Canteen Connect</title>

    <link rel="stylesheet" href="bootStrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="style_css/headerfooter.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

        .nav-link {
            color: white !important;
        }

        .nav-link:hover {
            color: #ffae42 !important;
        }

        .main-content {
            flex: 1;
            padding: 40px 15px;
        }

        .heading {
            color: #172b4d;
            font-weight: bold;
        }

        .table-card {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .table th {
            background-color: #172b4d;
            color: white;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .approved {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .rejected {
            background-color: #f8d7da;
            color: #842029;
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
                        Apply Leave
                    </a>
                </li>

                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>


<!-- Main Content -->
<div class="container main-content">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <div>
            <h3 class="heading">My Leave Applications</h3>

            <p class="text-muted">
                Check the status of your leave requests.
            </p>
        </div>

        <a href="applyleave.php" class="btn btn-orange">
            <i class="bi bi-plus-circle"></i>
            Apply New Leave
        </a>

    </div>


    <div class="table-card">

        <div class="table-responsive">

            <table class="table table-bordered table-hover text-center">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>From Date</th>
                        <th>To Date</th>
                        <th>Reason</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (mysqli_num_rows($result) > 0) { ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td>
                                    <?php echo $row['id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['from_date']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['to_date']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['reason']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['applied_date']); ?>
                                </td>

                                <td>

                                    <?php
                                    $status = $row['status'];

                                    if ($status == "Pending") {
                                        echo '<span class="status pending">Pending</span>';
                                    } elseif ($status == "Approved") {
                                        echo '<span class="status approved">Approved</span>';
                                    } elseif ($status == "Rejected") {
                                        echo '<span class="status rejected">Rejected</span>';
                                    } else {
                                        echo htmlspecialchars($status);
                                    }
                                    ?>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="6" class="text-muted py-4">

                                <i class="bi bi-calendar-x fs-2"></i>

                                <p class="mb-0 mt-2">
                                    You have not submitted any leave applications yet.
                                </p>

                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<?php require "footer.php"; ?>

<script src="bootStrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
