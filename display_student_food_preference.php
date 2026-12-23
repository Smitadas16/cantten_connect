<?php
session_start();
require "db.php";

//Admin session verification
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

$conn = get_connection();

// Fetch student preferences
$sql = "SELECT
            fp.preference_id,
            s.name AS student_name,
            s.sic,
            mi.food_name,
            fp.meal_type,
            fp.quantity,
            fp.preference_date,
            fp.total_price,
            fp.special_instructions

        FROM food_preferences fp

        INNER JOIN students s
            ON fp.user_id = s.student_id

        INNER JOIN menu_items mi
            ON fp.menu_item_id = mi.id

        WHERE fp.user_type = 'Student'

        ORDER BY fp.created_at DESC,
                 fp.preference_id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Preferences | Admin</title>

    <link rel="stylesheet" href="bootStrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="style_css/headerfooter.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        /* Footer positioning */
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
            padding: 35px;
            flex: 1;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h2 {
            color: #172b4d;
            font-weight: 700;
        }

        .page-header p {
            color: #777;
        }

        .back-btn {
            background: #172b4d;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
        }

        .back-btn:hover {
            background: #263e65;
            color: white;
        }

        .content-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .content-card h4 {
            color: #172b4d;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .table thead th {
            background: #172b4d;
            color: white;
            padding: 14px;
            white-space: nowrap;
            font-size: 13px;
        }

        .table tbody td {
            padding: 14px;
            font-size: 13px;
            vertical-align: middle;
        }

        .meal-badge {
            background: #fff0dc;
            color: #d97613;
            padding: 6px 10px;
            border-radius: 5px;
            font-weight: 600;
        }

        .no-data {
            text-align: center;
            padding: 50px !important;
            color: #777;
        }

        .no-data i {
            font-size: 40px;
            color: #f28c28;
        }

        /* Responsive design */
        @media(max-width: 768px) {

            .main-container {
                padding: 15px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

    </style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark staff-navbar">

    <div class="container">

        <a class="navbar-brand" href="admindashboard.php">
            Canteen Connect
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#staffNavbar">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="staffNavbar">

            <div class="navbar-nav ms-auto align-items-lg-center">

                <a href="admindashboard.php" class="nav-link">
                    Back to Dashboard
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

    <div class="page-header">

        <div>

            <h2>
                <i class="bi bi-mortarboard-fill"></i>
                Student Food Preferences
            </h2>

            <p>
                View all food preferences submitted by students.
            </p>

        </div>

        <a href="admin_food_preference.php" class="back-btn">

            <i class="bi bi-arrow-left"></i>
            Back

        </a>

    </div>


    <!-- Student Preference Table -->
    <div class="content-card">

        <h4>
            <i class="bi bi-list-ul"></i>
            Student Preference Details
        </h4>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>
                        <th>Sl No.</th>
                        <th>Student Name</th>
                        <th>SIC</th>
                        <th>Food Item</th>
                        <th>Meal Type</th>
                        <th>Quantity</th>
                        <th>Preference Date</th>
                        <th>Total Price</th>
                        <th>Instructions</th>
                    </tr>

                </thead>

                <tbody>

                <?php

                if ($result && $result->num_rows > 0) {

                    $count = 1;

                    while ($row = $result->fetch_assoc()) {

                ?>

                    <tr>

                        <td><?= $count++; ?></td>

                        <td>
                            <?= htmlspecialchars($row['student_name']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['sic']); ?>
                        </td>

                        <td>
                            <strong>
                                <?= htmlspecialchars($row['food_name']); ?>
                            </strong>
                        </td>

                        <td>
                            <span class="meal-badge">
                                <?= htmlspecialchars($row['meal_type']); ?>
                            </span>
                        </td>

                        <td>
                            <?= (int)$row['quantity']; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['preference_date']); ?>
                        </td>

                        <td>
                            ₹<?= number_format((float)$row['total_price'], 2); ?>
                        </td>

                        <td>
                            <?= !empty($row['special_instructions'])
                                ? htmlspecialchars($row['special_instructions'])
                                : 'N/A'; ?>
                        </td>

                    </tr>

                <?php

                    }

                } else {

                ?>

                    <tr>

                        <td colspan="9" class="no-data">

                            <i class="bi bi-inbox"></i>

                            <h5 class="mt-3">
                                No Student Preferences Found
                            </h5>

                            <p>
                                Student food preferences will appear here.
                            </p>

                        </td>

                    </tr>

                <?php
                }
                ?>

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