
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

$id = "";
$food_name = "";
$meal_type = "";
$description = "";
$price = "";
$menu_date = "";

// Get food item ID
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Fetch existing food details
    $sql = "SELECT * FROM menu_items WHERE id = ?";
    $ps = $conn->prepare($sql);
    $ps->bind_param("i", $id);
    $ps->execute();

    $result = $ps->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        $food_name = $row['food_name'];
        $meal_type = $row['meal_type'];
        $description = $row['description'];
        $price = $row['price'];
        $menu_date = $row['menu_date'];

    } else {
        header("Location: viewmenu.php");
        exit();
    }

    $ps->close();

} else {
    header("Location: viewmenu.php");
    exit();
}


// Update food details
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $food_name = $_POST['food_name'];
    $meal_type = $_POST['meal_type'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $menu_date = $_POST['menu_date'];

    try {

        $sql = "UPDATE menu_items SET
                food_name = ?,
                meal_type = ?,
                description = ?,
                price = ?,
                menu_date = ?
                WHERE id = ?";

        $ps = $conn->prepare($sql);

        $ps->bind_param(
            "sssdsi",
            $food_name,
            $meal_type,
            $description,
            $price,
            $menu_date,
            $id
        );

        if ($ps->execute()) {

            header("Location: viewmenu.php");
            exit();

        } else {
            $msg = "Unable to update food menu.";
            $error = true;
        }

        $ps->close();

    } catch (mysqli_sql_exception $e) {

        $msg = "Something went wrong. Please try again.";
        $error = true;

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Food Menu | Canteen Connect</title>

    <link href="bootStrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style_css/headerfooter.css">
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

        .form-card {
            max-width: 750px;
            margin: auto;
            background-color: white;
            border: none;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .form-title {
            color: #172b4d;
            font-weight: bold;
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            text-align: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-label {
            color: #172b4d;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            padding: 11px;
            border-radius: 7px;
            border: 1px solid #ced4da;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #f28c28;
            box-shadow: 0 0 0 0.2rem rgba(242,140,40,0.15);
        }

        /* Buttons */

        .btn-add {
            background-color: #f28c28;
            color: white;
            padding: 10px 25px;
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
            padding: 10px 25px;
            border-radius: 6px;
        }

        .btn-back:hover {
            background-color: #243f68;
            color: white;
        }

        @media(max-width: 576px) {

            .main-section {
                padding: 25px 12px;
            }

            .form-card {
                padding: 20px;
            }

            .form-title {
                font-size: 24px;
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
                        <a class="btn logout-btn" href="logout.php">
                            Logout
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>


    <!-- Main Form Section -->

    <div class="container-fluid main-section">

        <div class="form-card">

            <h2 class="form-title">Update Food Menu</h2>

            <p class="subtitle">
                Edit the food details and update the canteen menu.
            </p>


            <!-- Message -->

            <?php if ($msg != "") { ?>

                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($msg); ?>
                </div>

            <?php } ?>


            <!-- Form -->

            <form method="POST" action="">

                <input type="hidden" name="id"
                    value="<?php echo htmlspecialchars($id); ?>">

                <div class="mb-3">

                    <label class="form-label">Food Name *</label>

                    <input type="text"
                        name="food_name"
                        class="form-control"
                        placeholder="Enter food name"
                        value="<?php echo htmlspecialchars($food_name); ?>"
                        required>

                </div>


                <div class="mb-3">

                    <label class="form-label">Meal Type *</label>

                    <select name="meal_type" class="form-select" required>

                        <option value="">Select Meal Type</option>

                        <option value="Breakfast"
                            <?php if ($meal_type == "Breakfast") echo "selected"; ?>>
                            Breakfast
                        </option>

                        <option value="Lunch"
                            <?php if ($meal_type == "Lunch") echo "selected"; ?>>
                            Lunch
                        </option>

                        <option value="Dinner"
                            <?php if ($meal_type == "Dinner") echo "selected"; ?>>
                            Dinner
                        </option>

                    </select>

                </div>


                <div class="mb-3">

                    <label class="form-label">Description</label>

                    <textarea name="description"
                        class="form-control"
                        placeholder="Enter food description"
                        rows="3"><?php echo htmlspecialchars($description); ?></textarea>

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Price (₹) *</label>

                        <input type="number"
                            name="price"
                            class="form-control"
                            step="0.01"
                            min="0.01"
                            placeholder="Enter price"
                            value="<?php echo htmlspecialchars($price); ?>"
                            required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">Menu Date *</label>

                        <input type="date"
                            name="menu_date"
                            class="form-control"
                            value="<?php echo htmlspecialchars($menu_date); ?>"
                            required>

                    </div>

                </div>


                <!-- Buttons -->

                <div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">

                    <button type="submit" class="btn btn-add">
                        Update Menu
                    </button>

                    <a href="viewmenu.php" class="btn btn-back">
                        Back to Menu
                    </a>

                </div>

            </form>

        </div>

    </div>


    <!-- Footer -->

    <?php require "footer.php"; ?>


    <script src="bootStrap/javascript/bootstrap.min.js"></script>

</body>

</html>

<?php
$conn->close();
?>
