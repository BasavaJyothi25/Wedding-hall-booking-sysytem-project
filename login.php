<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<?php
if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];
    include 'dbconfig.php';
    $sql="SELECT * FROM admin WHERE username='$username' and password='$password';";
    $result=$conn->query($sql);
    if($result->num_rows>0)
        {
        echo "<meta http-equiv='refresh' content='0;adminlogin.php'/>";
    }
    else{
        echo "<script>alert('Invalid username or password')</script>";
          echo "<meta http-equiv='refresh' content='0;index.php'/>";
    }
}
 else {
     header("location:index.php");
    
}
session_start();

// Check if admin is already logged in
if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: addhall.php"); // Redirect to add hall page
    exit;
}
?>
