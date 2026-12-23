
<?php
session_start();

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

require_once "teacher_login_db_connect.php";

$conn = get_connection();

$teacher_id = $_SESSION['teacher_id'];
$teacher_name = $_SESSION['teacher_name'] ?? "Teacher";
$user_type = "Teacher";

$today = date("Y-m-d");
$menu_date = $_GET['menu_date'] ?? $today;

$success_message = "";
$error_message = "";

// Validate selected date
$dateObject = DateTime::createFromFormat('Y-m-d', $menu_date);

if (!$dateObject || $dateObject->format('Y-m-d') !== $menu_date) {
    $menu_date = $today;
}

// --------------------------------------------------
// SAVE FOOD PREFERENCES
// --------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save_preferences'])) {

    $preference_date = $_POST['preference_date'] ?? $today;
    $selected_items = $_POST['food_items'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $instructions = trim($_POST['special_instructions'] ?? '');

    $dateCheck = DateTime::createFromFormat('Y-m-d', $preference_date);

    if (!$dateCheck || $dateCheck->format('Y-m-d') !== $preference_date) {

        $error_message = "Please select a valid date.";

    } elseif (!is_array($selected_items) || empty($selected_items)) {

        $error_message = "Please select at least one food item.";

    } elseif (!is_array($quantities)) {

        $error_message = "Invalid quantity details.";

    } else {

        $transaction_started = false;

        try {

            $conn->begin_transaction();
            $transaction_started = true;

            $check_sql = "SELECT food_name, meal_type, price
                          FROM menu_items
                          WHERE id = ? AND menu_date = ?";

            $check_stmt = $conn->prepare($check_sql);

            $insert_sql = "INSERT INTO food_preferences
                (user_id, user_type, menu_item_id, meal_type,
                 quantity, preference_date, total_price, special_instructions)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $insert_stmt = $conn->prepare($insert_sql);

            foreach ($selected_items as $item_id) {

                $item_id = filter_var($item_id, FILTER_VALIDATE_INT);

                if (!$item_id || !isset($quantities[$item_id])) {
                    throw new Exception("Invalid food item selected.");
                }

                $quantity = filter_var(
                    $quantities[$item_id],
                    FILTER_VALIDATE_INT
                );

                if (!$quantity || $quantity < 1 || $quantity > 100) {
                    throw new Exception("Please enter a valid quantity.");
                }

                // Check that the food item exists for the selected date
                $check_stmt->bind_param(
                    "is",
                    $item_id,
                    $preference_date
                );

                $check_stmt->execute();

                $result = $check_stmt->get_result();

                if ($result->num_rows === 0) {
                    throw new Exception("Selected food item is not available.");
                }

                $food = $result->fetch_assoc();

                $meal_type = $food['meal_type'];
                $price = (float)$food['price'];

                $total_price = $price * $quantity;

                // Save the selected food item
                $insert_stmt->bind_param(
                    "isisisds",
                    $teacher_id,
                    $user_type,
                    $item_id,
                    $meal_type,
                    $quantity,
                    $preference_date,
                    $total_price,
                    $instructions
                );

                $insert_stmt->execute();
            }

            $conn->commit();
            $transaction_started = false;

            $check_stmt->close();
            $insert_stmt->close();

            header(
                "Location: teacher_dashboard.php?menu_date=" .
                urlencode($preference_date) .
                "&saved=1#my-preferences"
            );

            exit();

        } catch (Throwable $e) {

            if ($transaction_started) {
                $conn->rollback();
            }

            $error_message = "Unable to save preferences: " . $e->getMessage();
        }
    }

    $menu_date = $preference_date;
}

// Success message
if (isset($_GET['saved'])) {
    $success_message = "Your food preferences have been saved successfully!";
}

// --------------------------------------------------
// FETCH MENU ITEMS
// --------------------------------------------------

$menu_sql = "SELECT id, food_name, meal_type, description, price
             FROM menu_items
             WHERE menu_date = ?
             ORDER BY food_name";

$menu_stmt = $conn->prepare($menu_sql);

$menu_stmt->bind_param("s", $menu_date);

$menu_stmt->execute();

$menu_result = $menu_stmt->get_result();

$menu_items = [
    "Breakfast" => [],
    "Lunch" => [],
    "Dinner" => []
];

while ($row = $menu_result->fetch_assoc()) {

    $meal = trim($row['meal_type']);

    if (isset($menu_items[$meal])) {
        $menu_items[$meal][] = $row;
    }
}

$menu_stmt->close();

// --------------------------------------------------
// FETCH SAVED PREFERENCES
// --------------------------------------------------

$preference_sql = "SELECT
                        fp.preference_id,
                        fp.meal_type,
                        fp.quantity,
                        fp.total_price,
                        fp.special_instructions,
                        mi.food_name
                   FROM food_preferences fp
                   LEFT JOIN menu_items mi
                       ON fp.menu_item_id = mi.id
                   WHERE fp.user_id = ?
                     AND fp.user_type = ?
                     AND fp.preference_date = ?
                   ORDER BY FIELD(fp.meal_type,
                       'Breakfast', 'Lunch', 'Dinner'),
                       fp.preference_id DESC";

$preference_stmt = $conn->prepare($preference_sql);

$preference_stmt->bind_param(
    "iss",
    $teacher_id,
    $user_type,
    $menu_date
);

$preference_stmt->execute();

$preference_result = $preference_stmt->get_result();

$preferences = [];
$daily_total = 0;

while ($row = $preference_result->fetch_assoc()) {

    $preferences[] = $row;

    $daily_total += (float)$row['total_price'];
}

$preference_stmt->close();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teacher Dashboard | Canteen Connect</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        :root {
            --navy: #17243a;
            --orange: #e58b32;
            --light: #f5f7fb;
            --muted: #718096;
        }

        body {
            background: var(--light);
            font-family: Arial, sans-serif;
            color: #263449;
        }

        .navbar {
            background: var(--navy);
            padding: 15px 0;
        }

        .navbar-brand {
            color: white !important;
            font-size: 23px;
            font-weight: bold;
        }

        .navbar .nav-link {
            color: #e8edf5 !important;
            margin-left: 12px;
        }

        .navbar .nav-link:hover {
            color: var(--orange) !important;
        }

        .welcome-section {
            background: var(--navy);
            color: white;
            padding: 35px;
            border-radius: 16px;
            margin-top: 30px;
        }

        .welcome-section h2 {
            font-weight: bold;
        }

        .welcome-section p {
            color: #d5deeb;
        }

        .section-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-top: 25px;
            box-shadow: 0 4px 18px rgba(23, 36, 58, 0.06);
        }

        .section-title {
            color: var(--navy);
            font-weight: bold;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        /* Meal tabs */

        .meal-tabs {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .meal-tab {
            flex: 1;
            min-width: 120px;
            padding: 15px;
            border: 1px solid #e2e7ef;
            border-radius: 10px;
            background: white;
            color: var(--navy);
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .meal-tab:hover {
            border-color: var(--orange);
        }

        .meal-tab.active {
            background: var(--navy);
            color: white;
            border-color: var(--navy);
        }

        .meal-panel {
            display: none;
        }

        .meal-panel.active {
            display: block;
        }

        .food-card {
            border: 1px solid #e6eaf0;
            border-radius: 12px;
            padding: 17px;
            height: 100%;
            transition: 0.2s;
        }

        .food-card:hover {
            border-color: var(--orange);
            box-shadow: 0 4px 12px rgba(229, 139, 50, 0.10);
        }

        .food-name {
            color: var(--navy);
            font-weight: bold;
        }

        .food-description {
            color: var(--muted);
            font-size: 13px;
            min-height: 20px;
        }

        .food-price {
            color: #d4771d;
            font-weight: bold;
        }

        .quantity-input {
            max-width: 85px;
        }

        .form-check-input:checked {
            background-color: var(--orange);
            border-color: var(--orange);
        }

        .btn-orange {
            background: var(--orange);
            color: white;
            border: none;
            padding: 11px 25px;
            font-weight: bold;
            border-radius: 8px;
        }

        .btn-orange:hover {
            background: #cc7520;
            color: white;
        }

        .btn-navy {
            background: var(--navy);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
        }

        .btn-navy:hover {
            background: #263b5c;
            color: white;
        }

        .total-box {
            background: #fff6eb;
            border: 1px solid #f4d8b6;
            padding: 18px;
            border-radius: 10px;
        }

        .total-amount {
            color: #c36a17;
            font-size: 24px;
            font-weight: bold;
        }

        .table thead th {
            background: var(--navy);
            color: white;
            font-weight: 500;
            white-space: nowrap;
        }

        .table td,
        .table th {
            padding: 13px;
            vertical-align: middle;
        }

        .meal-badge {
            background: #fff0dc;
            color: #a65d1c;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .empty-message {
            text-align: center;
            padding: 35px 15px;
            color: var(--muted);
        }

        footer {
            text-align: center;
            padding: 25px 0;
            color: var(--muted);
            font-size: 13px;
        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="teacher_dashboard.php">
            Canteen Connect
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="teacher_dashboard.php">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="available_menu.php">Available Menu</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#my-preferences">My Orders</a>
                </li>

            

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            </ul>

        </div>

    </div>

</nav>


<div class="container pb-4">

    <!-- WELCOME -->

    <div class="welcome-section">

        <h2>Welcome, <?= e($teacher_name) ?>!</h2>

        <p>
            Choose your meals, select food items and manage your daily food preferences.
        </p>

        <a href="available_menu.php" class="btn btn-orange mt-2">
            View Available Menu
        </a>

    </div>


    <!-- ALERTS -->

    <?php if ($success_message): ?>

        <div class="alert alert-success mt-4">
            <?= e($success_message) ?>
        </div>

    <?php endif; ?>


    <?php if ($error_message): ?>

        <div class="alert alert-danger mt-4">
            <?= e($error_message) ?>
        </div>

    <?php endif; ?>


    <!-- FOOD PREFERENCE SECTION -->

    <div class="section-card" id="food-preference">

        <h4 class="section-title">
            Choose Your Food Preferences
        </h4>

        <p class="section-subtitle">
            Select your preferred food from Breakfast, Lunch and Dinner.
        </p>


        <!-- DATE SELECTOR -->

        <form method="GET" action="teacher_dashboard.php"
              class="row align-items-end g-3 mt-2 mb-3">

            <div class="col-md-4">

                <label class="form-label fw-bold">
                    Select Menu Date
                </label>

                <input type="date"
                       name="menu_date"
                       class="form-control"
                       value="<?= e($menu_date) ?>"
                       required>

            </div>

            <div class="col-md-3">

                <button type="submit" class="btn btn-navy w-100">
                    View Menu
                </button>

            </div>

        </form>


        <?php
        $has_menu = false;

        foreach ($menu_items as $items) {
            if (!empty($items)) {
                $has_menu = true;
                break;
            }
        }
        ?>


        <?php if ($has_menu): ?>

        <!-- IMPORTANT: ONE FORM FOR ALL THREE MEALS -->

        <form method="POST" action="teacher_dashboard.php">

            <input type="hidden"
                   name="preference_date"
                   value="<?= e($menu_date) ?>">


            <!-- MEAL TABS -->

            <div class="meal-tabs">

                <button type="button"
                        class="meal-tab active"
                        data-meal="Breakfast">

                    🌅 Breakfast

                    <span class="d-block small mt-1">
                        <?= count($menu_items['Breakfast']) ?> Items
                    </span>

                </button>


                <button type="button"
                        class="meal-tab"
                        data-meal="Lunch">

                    ☀️ Lunch

                    <span class="d-block small mt-1">
                        <?= count($menu_items['Lunch']) ?> Items
                    </span>

                </button>


                <button type="button"
                        class="meal-tab"
                        data-meal="Dinner">

                    🌙 Dinner

                    <span class="d-block small mt-1">
                        <?= count($menu_items['Dinner']) ?> Items
                    </span>

                </button>

            </div>


            <!-- BREAKFAST PANEL -->

            <div class="meal-panel active" id="Breakfast">

                <h5 class="section-title mb-3">
                    Breakfast Menu
                </h5>

                <?php if (!empty($menu_items['Breakfast'])): ?>

                    <div class="row g-3">

                        <?php foreach ($menu_items['Breakfast'] as $food): ?>

                            <div class="col-md-6 col-lg-4">

                                <div class="food-card">

                                    <div class="d-flex justify-content-between">

                                        <span class="food-name">
                                            <?= e($food['food_name']) ?>
                                        </span>

                                        <span class="food-price">
                                            ₹<?= number_format((float)$food['price'], 2) ?>
                                        </span>

                                    </div>

                                    <p class="food-description mt-2">
                                        <?= e($food['description'] ?: 'No description available') ?>
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center mt-3">

                                        <div class="form-check">

                                            <input class="form-check-input food-checkbox"
                                                   type="checkbox"
                                                   name="food_items[]"
                                                   value="<?= (int)$food['id'] ?>"
                                                   id="food<?= (int)$food['id'] ?>"
                                                   data-price="<?= e($food['price']) ?>">

                                            <label class="form-check-label"
                                                   for="food<?= (int)$food['id'] ?>">
                                                Select
                                            </label>

                                        </div>

                                        <div>

                                            <label class="small">Quantity</label>

                                            <input type="number"
                                                   class="form-control form-control-sm quantity-input food-quantity"
                                                   name="quantity[<?= (int)$food['id'] ?>]"
                                                   min="1"
                                                   max="100"
                                                   value="1"
                                                   disabled>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="empty-message">
                        No Breakfast menu available for this date.
                    </div>

                <?php endif; ?>

            </div>


            <!-- LUNCH PANEL -->

            <div class="meal-panel" id="Lunch">

                <h5 class="section-title mb-3">
                    Lunch Menu
                </h5>

                <?php if (!empty($menu_items['Lunch'])): ?>

                    <div class="row g-3">

                        <?php foreach ($menu_items['Lunch'] as $food): ?>

                            <div class="col-md-6 col-lg-4">

                                <div class="food-card">

                                    <div class="d-flex justify-content-between">

                                        <span class="food-name">
                                            <?= e($food['food_name']) ?>
                                        </span>

                                        <span class="food-price">
                                            ₹<?= number_format((float)$food['price'], 2) ?>
                                        </span>

                                    </div>

                                    <p class="food-description mt-2">
                                        <?= e($food['description'] ?: 'No description available') ?>
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center mt-3">

                                        <div class="form-check">

                                            <input class="form-check-input food-checkbox"
                                                   type="checkbox"
                                                   name="food_items[]"
                                                   value="<?= (int)$food['id'] ?>"
                                                   id="food<?= (int)$food['id'] ?>"
                                                   data-price="<?= e($food['price']) ?>">

                                            <label class="form-check-label"
                                                   for="food<?= (int)$food['id'] ?>">
                                                Select
                                            </label>

                                        </div>

                                        <div>

                                            <label class="small">Quantity</label>

                                            <input type="number"
                                                   class="form-control form-control-sm quantity-input food-quantity"
                                                   name="quantity[<?= (int)$food['id'] ?>]"
                                                   min="1"
                                                   max="100"
                                                   value="1"
                                                   disabled>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="empty-message">
                        No Lunch menu available for this date.
                    </div>

                <?php endif; ?>

            </div>


            <!-- DINNER PANEL -->

            <div class="meal-panel" id="Dinner">

                <h5 class="section-title mb-3">
                    Dinner Menu
                </h5>

                <?php if (!empty($menu_items['Dinner'])): ?>

                    <div class="row g-3">

                        <?php foreach ($menu_items['Dinner'] as $food): ?>

                            <div class="col-md-6 col-lg-4">

                                <div class="food-card">

                                    <div class="d-flex justify-content-between">

                                        <span class="food-name">
                                            <?= e($food['food_name']) ?>
                                        </span>

                                        <span class="food-price">
                                            ₹<?= number_format((float)$food['price'], 2) ?>
                                        </span>

                                    </div>

                                    <p class="food-description mt-2">
                                        <?= e($food['description'] ?: 'No description available') ?>
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center mt-3">

                                        <div class="form-check">

                                            <input class="form-check-input food-checkbox"
                                                   type="checkbox"
                                                   name="food_items[]"
                                                   value="<?= (int)$food['id'] ?>"
                                                   id="food<?= (int)$food['id'] ?>"
                                                   data-price="<?= e($food['price']) ?>">

                                            <label class="form-check-label"
                                                   for="food<?= (int)$food['id'] ?>">
                                                Select
                                            </label>

                                        </div>

                                        <div>

                                            <label class="small">Quantity</label>

                                            <input type="number"
                                                   class="form-control form-control-sm quantity-input food-quantity"
                                                   name="quantity[<?= (int)$food['id'] ?>]"
                                                   min="1"
                                                   max="100"
                                                   value="1"
                                                   disabled>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                <?php else: ?>

                    <div class="empty-message">
                        No Dinner menu available for this date.
                    </div>

                <?php endif; ?>

            </div>


            <!-- SPECIAL INSTRUCTIONS -->

            <div class="mt-4">

                <label class="form-label fw-bold">
                    Special Instructions (Optional)
                </label>

                <textarea name="special_instructions"
                          class="form-control"
                          rows="3"
                          placeholder="Enter your special instructions..."></textarea>

            </div>


            <!-- TOTAL -->

            <div class="total-box mt-4 d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>

                    <div class="fw-bold">
                        Estimated Total
                    </div>

                    <small class="text-muted">
                        Total for all selected meals
                    </small>

                </div>

                <div class="total-amount" id="grandTotal">
                    ₹0.00
                </div>

            </div>


            <!-- BUTTONS -->

            <div class="mt-4 text-end">

                <button type="reset"
                        class="btn btn-outline-secondary me-2">
                    Clear Selection
                </button>

                <button type="submit"
                        name="save_preferences"
                        value="1"
                        class="btn btn-orange">
                    Save My Preferences
                </button>

            </div>

        </form>

        <?php else: ?>

            <div class="empty-message">
                <h5>No Menu Available</h5>
                <p>
                    No food items have been added for this date.
                </p>
            </div>

        <?php endif; ?>

    </div>


    <!-- MY FOOD PREFERENCES -->

    <div class="section-card" id="my-preferences">

        <h4 class="section-title">
            My Food Preferences
        </h4>

        <p class="section-subtitle">
            Your saved Breakfast, Lunch and Dinner selections.
        </p>


        <?php if (!empty($preferences)): ?>

            <div class="table-responsive mt-4">

                <table class="table table-bordered table-hover">

                    <thead>

                        <tr>
                            <th>Sl. No.</th>
                            <th>Meal</th>
                            <th>Food Item</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                            <th>Instructions</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php $serial = 1; ?>

                        <?php foreach ($preferences as $preference): ?>

                            <tr>

                                <td><?= $serial++ ?></td>

                                <td>
                                    <span class="meal-badge">
                                        <?= e($preference['meal_type']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= e($preference['food_name'] ?? 'Menu item unavailable') ?>
                                </td>

                                <td>
                                    <?= (int)$preference['quantity'] ?>
                                </td>

                                <td class="fw-bold">
                                    ₹<?= number_format((float)$preference['total_price'], 2) ?>
                                </td>

                                <td>
                                    <?= !empty($preference['special_instructions'])
                                        ? e($preference['special_instructions'])
                                        : '—' ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="4" class="text-end">
                                Daily Total
                            </th>

                            <th colspan="2" class="text-success">
                                ₹<?= number_format($daily_total, 2) ?>
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        <?php else: ?>

            <div class="empty-message">

                <h5>No Preferences Found</h5>

                <p>
                    You have not saved any food preferences for
                    <?= e(date('d M Y', strtotime($menu_date))) ?>.
                </p>

            </div>

        <?php endif; ?>

    </div>

</div>


<footer>

    Canteen Connect &copy; <?= date("Y") ?> | Teacher Dashboard

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>

// --------------------------------------------------
// SWITCH BETWEEN BREAKFAST, LUNCH AND DINNER
// --------------------------------------------------

const mealTabs = document.querySelectorAll('.meal-tab');
const mealPanels = document.querySelectorAll('.meal-panel');

mealTabs.forEach(function(tab) {

    tab.addEventListener('click', function() {

        const selectedMeal = this.dataset.meal;

        // Remove active class from all tabs
        mealTabs.forEach(function(t) {
            t.classList.remove('active');
        });

        // Activate clicked tab
        this.classList.add('active');

        // Hide all meal panels
        mealPanels.forEach(function(panel) {
            panel.classList.remove('active');
        });

        // Show selected meal panel
        document.getElementById(selectedMeal).classList.add('active');

    });

});


// --------------------------------------------------
// AUTOMATIC TOTAL CALCULATION
// --------------------------------------------------

const checkboxes = document.querySelectorAll('.food-checkbox');

function calculateTotal() {

    let total = 0;

    checkboxes.forEach(function(checkbox) {

        const card = checkbox.closest('.food-card');

        const quantityInput = card.querySelector('.food-quantity');

        if (checkbox.checked) {

            quantityInput.disabled = false;

            let quantity = parseInt(quantityInput.value) || 1;

            if (quantity < 1) {
                quantity = 1;
                quantityInput.value = 1;
            }

            total += parseFloat(checkbox.dataset.price) * quantity;

        } else {

            quantityInput.disabled = true;

        }

    });

    document.getElementById('grandTotal').textContent =
        '₹' + total.toFixed(2);

}


// Checkbox events
checkboxes.forEach(function(checkbox) {

    checkbox.addEventListener('change', calculateTotal);

});


// Quantity events
document.querySelectorAll('.food-quantity').forEach(function(input) {

    input.addEventListener('input', calculateTotal);

});


// Reset form
document.querySelectorAll('button[type="reset"]').forEach(function(button) {

    button.addEventListener('click', function() {

        setTimeout(function() {
            calculateTotal();
        }, 0);

    });

});

</script>

</body>
</html>

<?php
$conn->close();
?>
