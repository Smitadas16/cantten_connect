
<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

require_once "db.php";

$msg = "";
$result = null;

try {

    $conn = get_connection();

    $sql = "SELECT * FROM menu_items ORDER BY menu_date DESC, id DESC";

    $result = $conn->query($sql);

}
catch (mysqli_sql_exception $se) {

    $msg = "Unable to load food menu. Please try again.";

}
catch (Exception $e) {

    $msg = "Something went wrong. Please try again.";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Food Menu | Canteen Connect</title>

    <link rel="stylesheet" href="bootStrap/css/bootstrap.min.css">

    <link href="style_css/headerfooter.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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
            padding: 8px 18px;
            border-radius: 6px;
        }

        .logout-btn:hover {
            background-color: #d97706;
            color: white;
        }

        /* Main Content */

        .main-section {
            flex: 1;
            padding-top: 45px;
            padding-bottom: 45px;
        }

        .page-title {
            color: #172b4d;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: #777;
            font-size: 15px;
        }

        /* Table Container */

        .table-container {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            margin-top: 25px;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #172b4d;
            color: white;
            padding: 15px;
            text-align: center;
            white-space: nowrap;
            font-size: 14px;
        }

        .table tbody td {
            text-align: center;
            vertical-align: middle;
            padding: 14px;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background-color: #f8f9fc;
        }

        /* Meal Badges */

        .meal-badge {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .breakfast {
            background-color: #f28c28;
        }

        .lunch {
            background-color: #198754;
        }

        .dinner {
            background-color: #172b4d;
        }

        /* Buttons */

        .btn-add {
            background-color: #f28c28;
            color: white;
            padding: 9px 18px;
            border: none;
            border-radius: 6px;
        }

        .btn-add:hover {
            background-color: #d97706;
            color: white;
        }

        .btn-back {
            background-color: #172b4d;
            color: white;
            padding: 9px 20px;
            border-radius: 6px;
        }

        .btn-back:hover {
            background-color: #243f68;
            color: white;
        }

        /* Empty Message */

        .empty-message {
            padding: 30px !important;
            color: #777;
        }

        @media(max-width: 576px) {

            .main-section {
                padding-top: 30px;
            }

            .page-title {
                font-size: 23px;
            }

            .table-container {
                padding: 12px;
            }

            .header-section {
                align-items: flex-start !important;
                gap: 15px;
                flex-direction: column;
            }

        }

    </style>

</head>

<body>

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand" href="admin_dashboard.php">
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
                        <a href="adminlogout.php" class="btn logout-btn">
                            Logout
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- Main Content -->

    <div class="container main-section">

        <!-- Page Heading -->

        <div class="d-flex justify-content-between align-items-center header-section">

            <div>

                <h2 class="page-title">Food Menu Details</h2>

                <p class="page-subtitle">
                    View all food items available in the canteen menu.
                </p>

            </div>

            <a href="addmenu.php" class="btn btn-add">
                + Add Food Menu
            </a>

        </div>


        <!-- Error Message -->

        <?php if ($msg != "") { ?>

            <div class="alert alert-danger mt-3">
                <?php echo htmlspecialchars($msg); ?>
            </div>

        <?php } ?>


        <!-- Food Menu Table -->

        <div class="table-container">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Food Name</th>
                            <th>Meal Type</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Menu Date</th>
                            <th>Action</th>
                        </tr>

                    <tbody>

    <?php if ($result && $result->num_rows > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($row['id']); ?>
                </td>

                <td>
                    <strong>
                        <?php echo htmlspecialchars($row['food_name']); ?>
                    </strong>
                </td>

                <td>
                    <?php
                    $meal = $row['meal_type'];
                    $badge = "";

                    if ($meal == "Breakfast") {
                        $badge = "breakfast";
                    } elseif ($meal == "Lunch") {
                        $badge = "lunch";
                    } elseif ($meal == "Dinner") {
                        $badge = "dinner";
                    }
                    ?>

                    <span class="meal-badge <?php echo $badge; ?>">
                        <?php echo htmlspecialchars($meal); ?>
                    </span>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                </td>

                <td>
                    <strong>
                        ₹<?php echo number_format((float)$row['price'], 2); ?>
                    </strong>
                </td>

                <td>
                    <?php echo htmlspecialchars(date("d-m-Y", strtotime($row['menu_date']))); ?>
                </td>

                <!-- Action Column -->
                <td>

                    <!-- Edit Button -->
                    <a href="update.php?id=<?php echo $row['id']; ?>"
                       class="btn btn-sm btn-primary me-1"
                       title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    <!-- Delete Button -->
                    <form action="delete.php" method="POST"
                          style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this food item?');">

                        <input type="hidden" name="id"
                               value="<?php echo $row['id']; ?>">

                        <button type="submit"
                                class="btn btn-sm btn-danger"
                                title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>

                    </form>

                </td>

            </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="7" class="text-center empty-message">

                No food menu records found.

                <br>

                <a href="addmenu.php" class="btn btn-add mt-3">
                    Add Your First Menu
                </a>

            </td>
        </tr>

    <?php } ?>

</tbody>
                </table>

            </div>

        </div>


        <!-- Back Button -->

        <div class="mt-4">

            <a href="admindashboard.php" class="btn btn-back">
                Back to Dashboard
            </a>

        </div>

    </div>


    <!-- Footer -->

    <?php require "footer.php"; ?>


    <script src="bootStrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php

if (isset($conn) && $conn) {
    $conn->close();
}

?>
