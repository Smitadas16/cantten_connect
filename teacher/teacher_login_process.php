
<?php

session_start();

require_once "teacher_login_db_connect.php";

$msg = "";
$error = false;

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    try {

        $email = $_POST['email'];
        $password = $_POST['password'];

        // Check email and password in teachers table
        $sql = "SELECT * FROM teachers WHERE email = ? AND password = ?";

        $conn = get_connection();

        $ps = $conn->prepare($sql);

        $ps->bind_param("ss", $email, $password);

        $ps->execute();

        $rs = $ps->get_result();

        if ($rs->num_rows == 1) {

            $teacher = $rs->fetch_assoc();

            // Store teacher details in session
            $_SESSION['teacher_name'] = $teacher['name'];
            $_SESSION['teacher_id'] = $teacher['teacher_id'];
            $_SESSION['user_type'] = "Teacher";

            // Redirect to teacher dashboard
            header("Location: teacher_dashboard.php");
            exit();

        } else {

            $msg = "Invalid Email or Password";

        }

    } 
    catch (mysqli_sql_exception $se) {

        $msg = "DB Error: " . $se->getMessage() . " @Line: " . $se->getLine();
        $error = true;

    } 
    catch (Exception $e) {

        $msg = "Error: " . $e->getMessage() . " @Line: " . $e->getLine();
        $error = true;

    }

}

// Redirect back to login if validation fails
if ($msg != "") {

    header("Location: teacher_login.php?error=invalid");
    exit();

}

?>
