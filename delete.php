
<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

require_once "db.php";

$conn = get_connection();

if (isset($_POST['id'])) {

    $id = (int)$_POST['id'];

    $sql = "DELETE FROM menu_items WHERE id=?";

    $ps = $conn->prepare($sql);
    $ps->bind_param("i", $id);

    if ($ps->execute()) {
        header("Location: viewmenu.php");
        exit();
    } else {
        echo "Unable to delete food item.";
    }

} else {
    header("Location: viewmenu.php");
    exit();
}

$conn->close();

?>
