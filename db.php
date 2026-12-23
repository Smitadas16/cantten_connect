<?php
function get_connection(){
      try{
        $host="localhost";
        $username="root";
        $password="";
        $db="canteen_connect";
        $port="3306";

        $conn=mysqli_connect($host,$username,$password,$db,$port);
        if($conn){
                //echo"database connected";
                return $conn;
            }  
    }
    catch(mysqli_sql_exception $e){
        echo "error: ".$e->getMessage()." @Line: " . $e->getLine();;

    }
}
?>