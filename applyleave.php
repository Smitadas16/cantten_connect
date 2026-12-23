
<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header("Location: stafflogin.php");
    exit();
}

require_once "db.php";
$conn = get_connection();

$staff_id = $_SESSION['staff_id'];

$message = "";
$message_type = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $reason = trim($_POST['reason']);

    if ($from_date > $to_date) {

        $message = "End date cannot be before start date!";
        $message_type = "danger";

    } elseif (empty($reason)) {

        $message = "Please enter the reason for leave!";
        $message_type = "danger";

    } else {

        $sql = "INSERT INTO staff_leave
                (staff_id, from_date, to_date, reason)
                VALUES (?, ?, ?, ?)";

        $ps = $conn->prepare($sql);
        $ps->bind_param("isss", $staff_id, $from_date, $to_date, $reason);

        if ($ps->execute()) {
            $message = "Leave application submitted successfully!";
            $message_type = "success";
        } else {
            $message = "Unable to submit leave application!";
            $message_type = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Apply Leave | Canteen Connect</title>

    <link rel="stylesheet" href="bootStrap/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="style_css\headerfooter.css">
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

        .leave-card {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            max-width: 650px;
            margin: auto;
        }

        .heading {
            color: #172b4d;
            font-weight: bold;
        }

        .form-label {
            font-weight: 600;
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
                    <a href="staff_orders.php" class="nav-link">
                        My Orders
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


<!-- Leave Application Form -->
<div class="container main-content">

    <div class="leave-card">

        <div class="text-center mb-4">

            <i class="bi bi-calendar2-plus"
               style="font-size:45px; color:#f28c28;"></i>

            <h3 class="heading mt-2">Apply for Leave</h3>

            <p class="text-muted">
                Submit your leave application to the Admin.
            </p>

        </div>

        <?php if (!empty($message)) { ?>

            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <form method="POST" action="applyleave.php">

            <div class="mb-3">

                <label class="form-label">From Date</label>

                <input type="date"
                       name="from_date"
                       class="form-control"
                       min="<?php echo date('Y-m-d'); ?>"
                       value="<?php echo htmlspecialchars($_POST['from_date'] ?? ''); ?>"
                       required>

            </div>


            <div class="mb-3">

                <label class="form-label">To Date</label>

                <input type="date"
                       name="to_date"
                       class="form-control"
                       min="<?php echo date('Y-m-d'); ?>"
                       value="<?php echo htmlspecialchars($_POST['to_date'] ?? ''); ?>"
                       required>

            </div>


            <div class="mb-4">

                <label class="form-label">Reason for Leave</label>

                <textarea name="reason"
                          class="form-control"
                          rows="4"
                          placeholder="Enter your reason for leave..."
                          required><?php echo htmlspecialchars($_POST['reason'] ?? ''); ?></textarea>

            </div>


            <button type="submit" class="btn btn-orange w-100">

                <i class="bi bi-send"></i>
                Submit Application

            </button>

            <a href="staffdashboard.php"
               class="btn btn-outline-secondary w-100 mt-2">

                Back to Dashboard

            </a>

        </form>

    </div>

</div>


<?php require "footer.php"; ?>

<script src="bootStrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
