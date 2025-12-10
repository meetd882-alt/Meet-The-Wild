<?php
session_start();
if($_SERVER['REQUEST_METHOD']=='POST'){
    $pass = $_POST['password'];
    $conn = new mysqli("localhost","root","","meet_wild");
    $res = $conn->query("SELECT * FROM admin WHERE MD5('$pass') = password");
    if($res->num_rows>0){
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        echo "Wrong password";
    }
}
