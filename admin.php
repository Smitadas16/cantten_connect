<?php
session_start();
require "db.php";
try{

   $conn=get_connection();
   if($_SERVER['REQUEST_METHOD']=="POST"){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $sql="SELECT *FROM admin WHERE email=?";
    $ps=mysqli_prepare($conn,$sql);
    $ps->bind_param("s",$email);
    $ps->execute();
    $res=$ps->get_result();
    $row=mysqli_fetch_assoc($res);
    if ($row) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            header("Location: admindashboard.php");
            exit();
        } else {
            header("Location: adminlogin.php?error=invalid");
            exit();
        }
   }else {
        header("Location: adminlogin.php?error=invalid");
        exit();
    }

}
}
catch(mysqli_sql_exception $e){
        echo "error: ".$e->getMessage()." @Line: " . $e->getLine();

    }
catch(Exception $e){
    echo "error: ".$e->getMessage()." @Line: " . $e->getLine();
}
?>validate it