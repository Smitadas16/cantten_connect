
<?php
session_start();
require "db.php";

if (!isset($_SESSION['staff_id'])) {
    header("Location: stafflogin.php");
    exit();
}

$conn = get_connection();

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['update'])) {

    $staff_id = (int)$_SESSION['staff_id'];
    $assignment_id = (int)$_POST['assignment_id'];
    $status = $_POST['status'];

    // Allow only these three statuses
    $allowed_status = ['Pending', 'Preparing', 'Completed'];

    if (!in_array($status, $allowed_status, true)) {
        header("Location: stafforder.php?error=invalid");
        exit();
    }

    // Update only the order assigned to the logged-in staff
    $sql = "UPDATE staff_orders
            SET status = ?,
                completed_at = CASE
                    WHEN ? = 'Completed' THEN NOW()
                    ELSE NULL
                END
            WHERE assignment_id = ?
            AND staff_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssii",
        $status,
        $status,
        $assignment_id,
        $staff_id
    );

    if ($stmt->execute()) {
        header("Location: stafforder.php?updated=1");
        exit();
    } else {
        header("Location: stafforder.php?error=failed");
        exit();
    }

} else {
    header("Location: stafforder.php");
    exit();
}
?>
