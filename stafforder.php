
<?php
session_start();
require "db.php";

$conn = get_connection();

if (!isset($_SESSION['staff_id'])) {
    header("Location: stafflogin.php");
    exit();
}

$staff_id = $_SESSION['staff_id'];

// Fetch assigned orders with food and user details
$sql = "SELECT
            so.assignment_id,
            so.order_id,
            so.status,
            so.assigned_at,
            fp.user_type,
            fp.meal_type,
            fp.quantity,
            fp.preference_date,
            fp.total_price,
            fp.special_instructions,
            mi.food_name,
            COALESCE(s.name, t.name) AS person_name,
            COALESCE(s.sic, t.email) AS person_identifier

        FROM staff_orders so

        INNER JOIN food_preferences fp
            ON so.order_id = fp.preference_id

        INNER JOIN menu_items mi
            ON fp.menu_item_id = mi.id

        LEFT JOIN students s
            ON fp.user_type = 'Student'
            AND fp.user_id = s.student_id

        LEFT JOIN teachers t
            ON fp.user_type = 'Teacher'
            AND fp.user_id = t.teacher_id

        WHERE so.staff_id = ?

        ORDER BY so.assigned_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $staff_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Assigned Orders | Canteen Connect</title>

    <link rel="stylesheet" href="bootStrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style_css/headerfooter.css">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .staff-navbar {
            background-color: #1b2533;
            padding: 12px 0;
        }

        .staff-navbar .navbar-brand {
            color: white;
            font-size: 21px;
            font-weight: bold;
        }

        .staff-navbar .nav-link {
            color: white;
            margin: 0 8px;
        }

        .staff-navbar .nav-link:hover {
            color: #f28c28;
        }

        .logout-btn {
            background-color: #f28c28;
            color: white;
            border-radius: 6px;
            padding: 8px 16px;
            font-weight: 600;
        }

        .logout-btn:hover {
            background-color: #d97515;
            color: white;
        }

        .main-container {
            min-height: 75vh;
            padding: 40px 15px;
        }

        .page-title {
            color: #1b2533;
            font-weight: 700;
        }

        .order-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .table thead th {
            background-color: #1b2533;
            color: white;
            white-space: nowrap;
            padding: 14px;
        }

        .table tbody td {
            padding: 14px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #fff8ef;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .preparing {
            background: #cfe2ff;
            color: #084298;
        }

        .completed {
            background: #d1e7dd;
            color: #0f5132;
        }

        .empty-message {
            text-align: center;
            padding: 35px;
            color: #777;
        }

        .update-form {
            min-width: 150px;
        }

        @media(max-width: 991px) {
            .staff-navbar .nav-link {
                padding: 10px 0;
            }

            .logout-btn {
                display: inline-block;
                width: fit-content;
                margin: 8px 0;
            }
        }

        @media(max-width: 576px) {
            .main-container {
                padding: 25px 10px;
            }

            .order-card {
                padding: 15px;
            }

            .page-title {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark staff-navbar">
    <div class="container">

        <a class="navbar-brand" href="staffdashboard.php">
            Canteen Connect
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#staffNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="staffNavbar">

            <div class="navbar-nav ms-auto align-items-lg-center">

                <a href="staffdashboard.php" class="nav-link">
                    Back to Dashboard
                </a>

                <a href="logout.php" class="btn logout-btn ms-lg-3">
                    Logout
                </a>

            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container main-container">

    <div class="mb-4">
        <h2 class="page-title">
            <i class="bi bi-clipboard-check"></i>
            Assigned Orders
        </h2>

        <p class="text-muted">
            View food preferences assigned by Admin and update their preparation status.
        </p>
    </div>

    <div class="order-card">

        <div class="table-responsive">

            <table class="table table-bordered table-hover text-center mb-0">

                <thead>
                    <tr>
                        <th>Assignment ID</th>
                        <th>Order ID</th>
                        <th>User Type</th>
                        <th>Name</th>
                        <th>SIC / Email</th>
                        <th>Food Item</th>
                        <th>Meal Type</th>
                        <th>Quantity</th>
                        <th>Preference Date</th>
                        <th>Total Price</th>
                        <th>Instructions</th>
                        <th>Status</th>
                        <th>Assigned At</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($result && $result->num_rows > 0) { ?>

                    <?php while ($row = $result->fetch_assoc()) { ?>

                        <?php
                        $status = $row['status'];
                        $status_class = "pending";

                        if ($status == "Preparing") {
                            $status_class = "preparing";
                        } elseif ($status == "Completed") {
                            $status_class = "completed";
                        }
                        ?>

                        <tr>

                            <td>
                                #<?php echo (int)$row['assignment_id']; ?>
                            </td>

                            <td>
                                #<?php echo (int)$row['order_id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['user_type']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['person_name'] ?? 'Unknown'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['person_identifier'] ?? '-'); ?>
                            </td>

                            <td>
                                <strong>
                                    <?php echo htmlspecialchars($row['food_name']); ?>
                                </strong>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['meal_type']); ?>
                            </td>

                            <td>
                                <?php echo (int)$row['quantity']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['preference_date']); ?>
                            </td>

                            <td>
                                ₹<?php echo htmlspecialchars($row['total_price']); ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $row['special_instructions'] ?? '-'
                                );
                                ?>
                            </td>

                            <td>
                                <span class="status <?php echo $status_class; ?>">
                                    <?php echo htmlspecialchars($status); ?>
                                </span>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['assigned_at']); ?>
                            </td>

                            <!-- Update Status -->
                            <td>

                                <form method="POST"
                                      action="update_status_bystaff.php"
                                      class="update-form"
                                      onsubmit="return confirm('Update this order status?');">

                                    <input type="hidden"
                                           name="assignment_id"
                                           value="<?php echo (int)$row['assignment_id']; ?>">

                                    <select name="status"
                                            class="form-select form-select-sm mb-2"
                                            required>

                                        <option value="Pending"
                                            <?php if ($status == "Pending") echo "selected"; ?>>
                                            Pending
                                        </option>

                                        <option value="Preparing"
                                            <?php if ($status == "Preparing") echo "selected"; ?>>
                                            Preparing
                                        </option>

                                        <option value="Completed"
                                            <?php if ($status == "Completed") echo "selected"; ?>>
                                            Completed
                                        </option>

                                    </select>

                                    <button type="submit"
                                            name="update"
                                            class="btn btn-warning btn-sm w-100">
                                        <i class="bi bi-pencil-square"></i>
                                        Update
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="14">

                            <div class="empty-message">
                                <i class="bi bi-inbox fs-1"></i>

                                <h5 class="mt-2">
                                    No Orders Assigned Yet
                                </h5>

                                <p class="mb-0">
                                    Your assigned food orders will appear here.
                                </p>
                            </div>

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
