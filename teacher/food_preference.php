
<?php
session_start();

require_once "teacher_login_db_connect.php";

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$teacher_name = $_SESSION['teacher_name'] ?? "Teacher";

$conn = get_connection();

$meal_type = "Breakfast";
$menu_date = date("Y-m-d");

// Fetch today's breakfast items
$sql = "SELECT * FROM menu_items
        WHERE meal_type = ?
        AND menu_date = ?
        ORDER BY food_name";

$ps = $conn->prepare($sql);
$ps->bind_param("ss", $meal_type, $menu_date);
$ps->execute();

$result = $ps->get_result();

$breakfast = [];
while ($row = $result->fetch_assoc()) {
    $breakfast[] = $row;
}

// Fetch today's lunch items
$meal_type = "Lunch";

$ps = $conn->prepare($sql);
$ps->bind_param("ss", $meal_type, $menu_date);
$ps->execute();

$result = $ps->get_result();

$lunch = [];
while ($row = $result->fetch_assoc()) {
    $lunch[] = $row;
}

// Fetch today's dinner items
$meal_type = "Dinner";

$ps = $conn->prepare($sql);
$ps->bind_param("ss", $meal_type, $menu_date);
$ps->execute();

$result = $ps->get_result();

$dinner = [];
while ($row = $result->fetch_assoc()) {
    $dinner[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Food Preference | Canteen Connect</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: Arial, sans-serif;
}

.navbar {
    background: #17243a;
    padding: 15px 30px;
}

.navbar-brand {
    color: white;
    font-size: 23px;
    font-weight: bold;
}

.navbar-brand:hover {
    color: #e58b32;
}

.main-container {
    max-width: 1000px;
    margin: 40px auto;
}

.page-heading {
    color: #17243a;
    font-weight: bold;
}

.preference-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.07);
}

.meal-heading {
    color: #17243a;
    font-weight: bold;
    border-bottom: 2px solid #e58b32;
    padding-bottom: 10px;
    margin-bottom: 20px;
}

.food-item {
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    padding: 15px;
    margin-bottom: 12px;
}

.food-item:hover {
    border-color: #e58b32;
}

.price {
    color: #e58b32;
    font-weight: bold;
}

.quantity {
    width: 80px;
}

.btn-submit {
    background: #e58b32;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 7px;
    font-weight: bold;
}

.btn-submit:hover {
    background: #cf7620;
    color: white;
}

.total-box {
    background: #17243a;
    color: white;
    padding: 20px;
    border-radius: 10px;
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="teacher_dashboard.php">
            Canteen Connect
        </a>

        <span class="text-white">
            Welcome, <?php echo htmlspecialchars($teacher_name); ?>
        </span>
    </div>
</nav>

<div class="container main-container">

    <div class="text-center mb-4">
        <h2 class="page-heading">Food Preference</h2>
        <p class="text-muted">
            Select your preferred food for today's meals.
        </p>
        <strong>Date: <?php echo date("d-m-Y"); ?></strong>
    </div>

    <form action="save_preference.php" method="POST" id="preferenceForm">

        <input type="hidden" name="preference_date"
               value="<?php echo $menu_date; ?>">

        <?php
        $meal_data = [
            "Breakfast" => $breakfast,
            "Lunch" => $lunch,
            "Dinner" => $dinner
        ];

        foreach ($meal_data as $meal => $items):
        ?>

        <div class="preference-card">

            <h4 class="meal-heading">
                <?php echo $meal; ?>
            </h4>

            <?php if (count($items) > 0): ?>

                <?php foreach ($items as $food): ?>

                <div class="food-item">

                    <div class="row align-items-center">

                        <div class="col-md-7">

                            <div class="form-check">

                                <input
                                    class="form-check-input food-check"
                                    type="checkbox"
                                    name="food_items[]"
                                    value="<?php echo $food['id']; ?>"
                                    data-price="<?php echo $food['price']; ?>"
                                    id="food<?php echo $food['id']; ?>"
                                >

                                <label class="form-check-label"
                                       for="food<?php echo $food['id']; ?>">

                                    <strong>
                                        <?php echo htmlspecialchars($food['food_name']); ?>
                                    </strong>

                                    <br>

                                    <small class="text-muted">
                                        <?php echo htmlspecialchars($food['description']); ?>
                                    </small>

                                </label>

                            </div>

                        </div>

                        <div class="col-md-2">
                            <span class="price">
                                ₹<?php echo number_format($food['price'], 2); ?>
                            </span>
                        </div>

                        <div class="col-md-3">

                            <label class="form-label">Quantity</label>

                            <input
                                type="number"
                                name="quantity[<?php echo $food['id']; ?>]"
                                class="form-control quantity"
                                value="1"
                                min="1"
                                disabled
                            >

                        </div>

                    </div>

                </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="text-muted">
                    No <?php echo strtolower($meal); ?> items available today.
                </p>

            <?php endif; ?>

        </div>

        <?php endforeach; ?>

        <div class="total-box mb-4">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0">Estimated Total</h5>

                <h3 class="mb-0" id="totalAmount">₹0.00</h3>

            </div>

        </div>

        <div class="text-center mb-5">

            <button type="submit" class="btn-submit">
                Save Food Preference
            </button>

            <a href="teacher_dashboard.php"
               class="btn btn-secondary ms-2">
                Back to Dashboard
            </a>

        </div>

    </form>

</div>

<script>

const checkboxes = document.querySelectorAll(".food-check");

function calculateTotal() {

    let total = 0;

    checkboxes.forEach(function(check) {

        const foodRow = check.closest(".food-item");
        const quantityInput = foodRow.querySelector(".quantity");

        if (check.checked) {

            const price = parseFloat(check.dataset.price);
            const quantity = parseInt(quantityInput.value) || 1;

            total += price * quantity;

        }

    });

    document.getElementById("totalAmount").innerText =
        "₹" + total.toFixed(2);
}

checkboxes.forEach(function(check) {

    const foodRow = check.closest(".food-item");
    const quantityInput = foodRow.querySelector(".quantity");

    check.addEventListener("change", function() {

        quantityInput.disabled = !this.checked;

        calculateTotal();

    });

    quantityInput.addEventListener("input", calculateTotal);

});

</script>

</body>
</html>
