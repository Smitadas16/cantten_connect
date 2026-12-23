
<?php
session_start();
require "db.php";

// Admin session verification
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

$conn = get_connection();

$message = "";
$message_type = "";

// Assign food to staff
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['assign'])) {

    $preference_id = (int)$_POST['preference_id'];
    $staff_id = (int)$_POST['staff_id'];
    $admin_id = (int)$_SESSION['admin_id'];

    // Check whether the preference exists
    $check_preference = $conn->prepare(
        "SELECT preference_id FROM food_preferences WHERE preference_id = ?"
    );
    $check_preference->bind_param("i", $preference_id);
    $check_preference->execute();
    $preference_result = $check_preference->get_result();

    // Check whether the staff member exists
    $check_staff = $conn->prepare(
        "SELECT id FROM staff WHERE id = ?"
    );
    $check_staff->bind_param("i", $staff_id);
    $check_staff->execute();
    $staff_result = $check_staff->get_result();

    if ($preference_result->num_rows == 0) {
        $message = "Food preference not found!";
        $message_type = "danger";

    } elseif ($staff_result->num_rows == 0) {
        $message = "Invalid staff member!";
        $message_type = "danger";

    } else {

        // Check whether this preference is already assigned
        $check_assignment = $conn->prepare(
            "SELECT assignment_id FROM staff_orders WHERE order_id = ?"
        );
        $check_assignment->bind_param("i", $preference_id);
        $check_assignment->execute();
        $assignment_result = $check_assignment->get_result();

        if ($assignment_result->num_rows > 0) {
            $message = "This food preference is already assigned!";
            $message_type = "warning";

        } else {

            // Insert assignment into staff_orders
            $sql = "INSERT INTO staff_orders
                    (order_id, staff_id, assigned_by, status)
                    VALUES (?, ?, ?, 'Pending')";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iii", $preference_id, $staff_id, $admin_id);

            if ($stmt->execute()) {
                header("Location: assignfood_staff_byadmin.php?success=1");
                exit();
            } else {
                $message = "Unable to assign food. Please try again.";
                $message_type = "danger";
            }
        }
    }
}

// Success message
if (isset($_GET['success'])) {
    $message = "Food successfully assigned to staff!";
    $message_type = "success";
}

// Fetch all staff members
$staff_sql = "SELECT id, name FROM staff ORDER BY name ASC";
$staff_result = $conn->query($staff_sql);

// Fetch all unassigned food preferences
$sql = "SELECT
            fp.preference_id,
            fp.user_type,
            fp.meal_type,
            fp.quantity,
            fp.preference_date,
            fp.total_price,
            fp.special_instructions,
            mi.food_name,
            COALESCE(s.name, t.name) AS person_name,
            COALESCE(s.sic, t.email) AS person_identifier

        FROM food_preferences fp

        LEFT JOIN students s
            ON fp.user_type = 'Student'
            AND fp.user_id = s.student_id

        LEFT JOIN teachers t
            ON fp.user_type = 'Teacher'
            AND fp.user_id = t.teacher_id

        INNER JOIN menu_items mi
            ON fp.menu_item_id = mi.id

        WHERE NOT EXISTS (
            SELECT 1
            FROM staff_orders so
            WHERE so.order_id = fp.preference_id
        )

        ORDER BY fp.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Assign Food to Staff | Canteen Connect</title>

    <link rel="stylesheet" href="bootStrap/css/bootstrap.min.css">

    <style>
        html, body {
            min-height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #172b4d;
            padding: 15px 30px;
        }

        .navbar-brand {
            color: white !important;
            font-weight: bold;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        .navbar a:hover {
            color: #f28c28;
        }

        .main-container {
            flex: 1;
            padding: 35px 20px;
        }

        .page-title {
            color: #172b4d;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .content-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .table th {
            background: #172b4d;
            color: white;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .btn-assign {
            background: #198754;
            color: white;
            border: none;
            padding: 7px 13px;
            border-radius: 5px;
        }

        .btn-assign:hover {
            background: #146c43;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #666;
        }

        footer {
            background: #172b4d;
            color: white;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">

            <a class="navbar-brand" href="admindashboard.php">
                Canteen Connect | Admin
            </a>

            <div>
                <a href="admindashboard.php">Home</a>
                <a href="adminlogout.php">Logout</a>
            </div>

        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container container-fluid">

        <h2 class="page-title">Assign Food to Staff</h2>

        <p class="text-muted mb-4">
            Assign student and teacher food preferences to canteen staff.
        </p>

        <?php if ($message != "") { ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <div class="content-box">

            <h5 class="mb-3">Unassigned Food Preferences</h5>

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>Sl. No.</th>
                            <th>User Type</th>
                            <th>Name</th>
                            <th>SIC / Email</th>
                            <th>Food Item</th>
                            <th>Meal Type</th>
                            <th>Quantity</th>
                            <th>Date</th>
                            <th>Total Price</th>
                            <th>Instructions</th>
                            <th>Select Staff</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        if ($result && $result->num_rows > 0) {

                            $i = 1;

                            while ($row = $result->fetch_assoc()) {
                        ?>

                            <tr>
                                <td><?php echo $i++; ?></td>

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
                                    <?php echo htmlspecialchars($row['food_name']); ?>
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
                                    <?php echo htmlspecialchars($row['special_instructions'] ?? '-'); ?>
                                </td>

                                <td style="min-width: 190px;">

                                    <form method="POST">

                                        <input type="hidden"
                                               name="preference_id"
                                               value="<?php echo (int)$row['preference_id']; ?>">

                                        <select name="staff_id"
                                                class="form-select form-select-sm mb-2"
                                                required>

                                            <option value="">Select Staff</option>

                                            <?php
                                            if ($staff_result && $staff_result->num_rows > 0) {

                                                $staff_result->data_seek(0);

                                                while ($staff = $staff_result->fetch_assoc()) {
                                            ?>

                                                <option value="<?php echo (int)$staff['id']; ?>">
                                                    <?php echo htmlspecialchars($staff['name']); ?>
                                                </option>

                                            <?php
                                                }
                                            }
                                            ?>

                                        </select>

                                        <button type="submit"
                                                name="assign"
                                                class="btn-assign">
                                            Assign
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php
                            }

                        } else {
                        ?>

                            <tr>
                                <td colspan="11" class="empty-message">
                                    No unassigned food preferences available.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

    <footer>
        © 2026 Canteen Connect | Admin Panel
    </footer>

    <script src="bootStrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
