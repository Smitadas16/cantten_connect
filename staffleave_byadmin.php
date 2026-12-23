
<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

require_once "db.php";

$conn = get_connection();

$msg = "";
$error = false;


// Approve or Reject Leave
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $status = $_POST['status'];

    if ($status == "Approved" || $status == "Rejected") {

        try {

            $sql = "UPDATE staff_leave SET status = ? WHERE id = ?";

            $ps = $conn->prepare($sql);
            $ps->bind_param("si", $status, $id);

            if ($ps->execute() && $ps->affected_rows >= 0) {
                header("Location: staffleave_byadmin.php");
                exit();
            } else {
                $msg = "Unable to update leave status.";
                $error = true;
            }

            $ps->close();

        } catch (mysqli_sql_exception $e) {

            $msg = "Something went wrong. Please try again.";
            $error = true;

        }
        catch (Exception $e) {

            $msg = "Something went wrong. Please try again.";
            $error = true;

        }

    }
}


// Fetch Staff Leave Applications
$sql = "SELECT staff_leave.*, staff.name
        FROM staff_leave
        INNER JOIN staff
        ON staff_leave.staff_id = staff.id
        ORDER BY staff_leave.applied_date DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Staff Leave | Canteen Connect</title>

    <link href="bootStrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="style_css/headerfooter.css" rel="stylesheet">

    <style>

        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */

        .navbar {
            background-color: #172b4d;
            padding: 15px 0;
        }

        .navbar-brand {
            color: white;
            font-size: 21px;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: white;
        }

        .nav-link {
            color: white !important;
        }

        .logout-btn {
            background-color: #f28c28;
            color: white;
            padding: 7px 18px;
            border-radius: 6px;
        }

        .logout-btn:hover {
            background-color: #d97706;
            color: white;
        }

        /* Main Section */

        .main-section {
            flex: 1;
            padding: 45px 15px;
        }

        .page-title {
            color: #172b4d;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
            font-size: 14px;
        }

        /* Table */

        .table-container {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .table thead th {
            background-color: #172b4d;
            color: white;
            text-align: center;
            padding: 14px;
            white-space: nowrap;
        }

        .table tbody td {
            text-align: center;
            vertical-align: middle;
            padding: 13px;
        }

        /* Status */

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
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

        /* Buttons */

        .btn-approve {
            background-color: #198754;
            color: white;
        }

        .btn-approve:hover {
            background-color: #146c43;
            color: white;
        }

        .btn-reject {
            background-color: #dc3545;
            color: white;
        }

        .btn-reject:hover {
            background-color: #bb2d3b;
            color: white;
        }

        .empty-message {
            padding: 30px !important;
            color: #777;
        }

        @media(max-width: 576px) {

            .main-section {
                padding: 25px 12px;
            }

            .table-container {
                padding: 12px;
            }

            .page-title {
                font-size: 23px;
            }

        }

    </style>

</head>

<body>

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand" href="admindashboard.php">
                Canteen Connect | Admin
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link" href="admindashboard.php">
                            Home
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


    <!-- Main Section -->

    <div class="container main-section">

        <h2 class="page-title">Staff Leave Management</h2>

        <p class="subtitle">
            View staff leave applications and approve or reject requests.
        </p>


        <!-- Message -->

        <?php if ($msg != "") { ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($msg); ?>
            </div>

        <?php } ?>


        <!-- Leave Table -->

        <div class="table-container">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Staff Name</th>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th>Reason</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if ($result && $result->num_rows > 0) { ?>

                            <?php while ($row =mysqli_fetch_assoc($result)) { ?>

                                <tr>

                                    <td>
                                        <?php echo htmlspecialchars($row['id']); ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars($row['name']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?php echo date("d-m-Y", strtotime($row['from_date'])); ?>
                                    </td>

                                    <td>
                                        <?php echo date("d-m-Y", strtotime($row['to_date'])); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['reason']); ?>
                                    </td>

                                    <td>
                                        <?php echo date("d-m-Y", strtotime($row['applied_date'])); ?>
                                    </td>

                                    <td>

                                        <?php
                                        $status = $row['status'];
                                        $status_class = strtolower($status);
                                        ?>

                                        <span class="status <?php echo $status_class; ?>">
                                            <?php echo htmlspecialchars($status); ?>
                                        </span>

                                    </td>

                                    <td>

                                        <?php if ($status == "Pending") { ?>

                                            <form method="POST" action="">

                                                <input type="hidden" name="id"
                                                    value="<?php echo $row['id']; ?>">

                                                <button type="submit"
                                                    name="status"
                                                    value="Approved"
                                                    class="btn btn-sm btn-approve mb-1">
                                                    Approve
                                                </button>

                                                <button type="submit"
                                                    name="status"
                                                    value="Rejected"
                                                    class="btn btn-sm btn-reject mb-1"
                                                    onclick="return confirm('Are you sure you want to reject this leave?');">
                                                    Reject
                                                </button>

                                            </form>

                                        <?php } else { ?>

                                            <span class="text-muted">
                                                No Action
                                            </span>

                                        <?php } ?>

                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="8" class="empty-message">
                                    No staff leave applications found.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <!-- Footer -->

    <?php require "footer.php"; ?>


    <script src="bootStrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php
$conn->close();
?>
