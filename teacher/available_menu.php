
<?php

require_once "teacher_login_db_connect.php";

$msg = "";
$breakfast = [];
$lunch = [];
$dinner = [];

try {

    $conn = get_connection();

    $sql = "SELECT * FROM menu_items
            WHERE menu_date = CURDATE()
            ORDER BY FIELD(meal_type, 'Breakfast', 'Lunch', 'Dinner'), food_name";

    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {

        if ($row['meal_type'] == "Breakfast") {
            $breakfast[] = $row;
        }
        else if ($row['meal_type'] == "Lunch") {
            $lunch[] = $row;
        }
        else if ($row['meal_type'] == "Dinner") {
            $dinner[] = $row;
        }

    }

}
catch (mysqli_sql_exception $se) {

    $msg = "DB Error: " . $se->getMessage();

}
catch (Exception $e) {

    $msg = "Error: " . $e->getMessage();

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Available Food Menu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #172b4d;
            padding: 15px;
        }

        .navbar-brand {
            color: white;
            font-size: 22px;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: #f28c28;
        }

        .page-title {
            color: #172b4d;
            font-weight: bold;
        }

        .date-text {
            color: #6c757d;
            font-size: 14px;
        }

        .meal-section {
            background-color: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.07);
        }

        .meal-heading {
            color: #172b4d;
            font-weight: bold;
            border-bottom: 3px solid #f28c28;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .food-card {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            height: 100%;
            transition: 0.3s;
        }

        .food-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.10);
        }

        .food-name {
            color: #172b4d;
            font-size: 18px;
            font-weight: bold;
        }

        .food-description {
            color: #6c757d;
            font-size: 14px;
            min-height: 40px;
        }

        .food-price {
            color: #f28c28;
            font-size: 18px;
            font-weight: bold;
        }

        .empty-message {
            color: #6c757d;
            text-align: center;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }

        .btn-back {
            background-color: #172b4d;
            color: white;
            padding: 10px 22px;
        }

        .btn-back:hover {
            background-color: #243f68;
            color: white;
        }

    </style>

</head>

<body>

    <!-- Navigation Bar -->

    <nav class="navbar">

        <div class="container">

            <a class="navbar-brand" href="teacher_dashboard.php">
                Canteen Connect
            </a>

            <a href="teacher_dashboard.php" class="btn btn-light">
                Dashboard
            </a>

        </div>

    </nav>


    <!-- Main Content -->

    <div class="container mt-5">

        <div class="mb-4">

            <h2 class="page-title">Today's Available Food Menu</h2>

            <p class="date-text">
                Menu Date:
                <?php echo date("d-m-Y"); ?>
            </p>

        </div>


        <?php if ($msg != "") { ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($msg); ?>
            </div>

        <?php } else { ?>


            <!-- BREAKFAST -->

            <div class="meal-section">

                <h4 class="meal-heading">Breakfast</h4>

                <?php if (count($breakfast) > 0) { ?>

                    <div class="row g-3">

                        <?php foreach ($breakfast as $food) { ?>

                            <div class="col-md-4">

                                <div class="food-card">

                                    <div class="food-name">
                                        <?php echo htmlspecialchars($food['food_name']); ?>
                                    </div>

                                    <p class="food-description mt-2">
                                        <?php echo htmlspecialchars($food['description'] ?? ''); ?>
                                    </p>

                                    <div class="food-price">
                                        ₹<?php echo htmlspecialchars($food['price']); ?>
                                    </div>

                                </div>

                            </div>

                        <?php } ?>

                    </div>

                <?php } else { ?>

                    <div class="empty-message">
                        No breakfast items available today.
                    </div>

                <?php } ?>

            </div>


            <!-- LUNCH -->

            <div class="meal-section">

                <h4 class="meal-heading">Lunch</h4>

                <?php if (count($lunch) > 0) { ?>

                    <div class="row g-3">

                        <?php foreach ($lunch as $food) { ?>

                            <div class="col-md-4">

                                <div class="food-card">

                                    <div class="food-name">
                                        <?php echo htmlspecialchars($food['food_name']); ?>
                                    </div>

                                    <p class="food-description mt-2">
                                        <?php echo htmlspecialchars($food['description'] ?? ''); ?>
                                    </p>

                                    <div class="food-price">
                                        ₹<?php echo htmlspecialchars($food['price']); ?>
                                    </div>

                                </div>

                            </div>

                        <?php } ?>

                    </div>

                <?php } else { ?>

                    <div class="empty-message">
                        No lunch items available today.
                    </div>

                <?php } ?>

            </div>


            <!-- DINNER -->

            <div class="meal-section">

                <h4 class="meal-heading">Dinner</h4>

                <?php if (count($dinner) > 0) { ?>

                    <div class="row g-3">

                        <?php foreach ($dinner as $food) { ?>

                            <div class="col-md-4">

                                <div class="food-card">

                                    <div class="food-name">
                                        <?php echo htmlspecialchars($food['food_name']); ?>
                                    </div>

                                    <p class="food-description mt-2">
                                        <?php echo htmlspecialchars($food['description'] ?? ''); ?>
                                    </p>

                                    <div class="food-price">
                                        ₹<?php echo htmlspecialchars($food['price']); ?>
                                    </div>

                                </div>

                            </div>

                        <?php } ?>

                    </div>

                <?php } else { ?>

                    <div class="empty-message">
                        No dinner items available today.
                    </div>

                <?php } ?>

            </div>


        <?php } ?>


        <!-- Back Button -->

        <div class="text-center mb-5">

            <a href="teacher_dashboard.php" class="btn btn-back">
                Back to Dashboard
            </a>

        </div>

    </div>

</body>

</html>

<?php

if (isset($conn) && $conn) {
    $conn->close();
}

?>
