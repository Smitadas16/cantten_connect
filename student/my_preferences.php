<?php

session_start();

require_once "../db.php";

// Check student login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$conn = get_connection();

$student_id = $_SESSION['id'];

// Fetch student's food preferences
$sql = "SELECT food_preferences.*, menu_items.food_name
        FROM food_preferences
        INNER JOIN menu_items
        ON food_preferences.menu_item_id = menu_items.id
        WHERE food_preferences.user_id = '$student_id'
        AND food_preferences.user_type = 'Student'
        ORDER BY food_preferences.preference_date DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Food Preferences - CanteenConnect</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="my_preference.css">

</head>

<body>

<nav class="navbar navbar-dark preference-navbar">

    <div class="container">

        <a class="navbar-brand" href="dashboard.php">
            CanteenConnect
        </a>

        <a href="dashboard.php" class="btn dashboard-link">
            Dashboard
        </a>

    </div>

</nav>


<div class="preferences-container">

    <div class="page-heading">

        <h2>My Food Preferences</h2>

        <p>View your saved food preferences and order details.</p>

    </div>


    <div class="preferences-card">

        <?php if ($result->num_rows > 0) { ?>

            <div class="table-responsive">

                <table class="table preferences-table">

                    <thead>

                        <tr>
                            <th>Food Name</th>
                            <th>Meal Type</th>
                            <th>Quantity</th>
                            <th>Total Price</th>
                            <th>Preference Date</th>
                            <th>Special Instructions</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php while ($row = $result->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?php echo htmlspecialchars($row['food_name']); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?php echo $row['meal_type']; ?>
                                </td>

                                <td>
                                    <?php echo $row['quantity']; ?>
                                </td>

                                <td class="price">
                                    Rs. <?php echo $row['total_price']; ?>
                                </td>

                                <td>
                                    <?php echo $row['preference_date']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['special_instructions'] ?? ''); ?>
                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        <?php } else { ?>

            <div class="no-preferences">

                <h5>No Food Preferences Found</h5>

                <p>You have not saved any food preferences yet.</p>

                <a href="food_preference.php" class="btn save-preference-btn">
                    Select Food Preference
                </a>

            </div>

        <?php } ?>


        <div class="back-section">

            <a href="dashboard.php" class="btn back-btn">
                Back to Dashboard
            </a>

        </div>

    </div>

</div>

</body>

</html>