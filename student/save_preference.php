<?php

session_start();

require "../db.php";

// Check student login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$conn = get_connection();

$student_id = $_SESSION['id'];

$preference_date = $_POST['preference_date'];

$special_instructions = $_POST['special_instructions'];

$food_items = $_POST['food_items'];

if (empty($food_items)) {

    echo "<script>
            alert('Please select at least one food item.');
            window.location.href = 'food_preference.php';
          </script>";

    exit();
}

foreach ($food_items as $food_id) {

    $quantity = $_POST['quantity'][$food_id];

    // Fetch food details
    $sql = "SELECT * FROM menu_items WHERE id = '$food_id'";

    $result = $conn->query($sql);

    $food = $result->fetch_assoc();

    $food_name = $food['food_name'];
    $meal_type = $food['meal_type'];
    $price = $food['price'];

    // Calculate total price
    $total_price = $price * $quantity;

    // Insert food preference into database
    $sql = "INSERT INTO food_preferences
            (user_id, user_type, menu_item_id, meal_type, quantity, preference_date, total_price, special_instructions)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $ps = $conn->prepare($sql);

    $user_type = "Student";

    $ps->bind_param(
        "isisisds",
        $student_id,
        $user_type,
        $food_id,
        $meal_type,
        $quantity,
        $preference_date,
        $total_price,
        $special_instructions
    );

    $ps->execute();


}

echo "<script>
        alert('Food preference saved successfully!');
        window.location.href = 'dashboard.php';
      </script>";

exit();

?>