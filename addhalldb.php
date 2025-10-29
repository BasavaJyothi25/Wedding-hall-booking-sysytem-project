<?php

if(isset($_POST['add_hall']))
{
    
    $name=$_POST['name'];
    $address=$_POST['address'];
    $capacity=$_POST['capacity'];
    $description=$_POST['description'];
    $phno=$_POST['phno'];
    include 'dbconfig.php';
    if($password==$repass)
    {
        $sql="insert into hall(id,name,address,capacity,description,phno)values(null,'$name','$address','$capacity','$description','$phno');";
            if($conn->query($sql))
                {
                echo "<script>alert('Hall Added Successfully')</script>";
                echo "<meta http-equiv='refresh' content='0;adminheader.php'/>";
                }
                else
                {
                echo "<script>alert('Error Adding Hall')</script>";
                echo "<meta http-equiv='refresh' content='0;addhall.php'/>";
                }
      } 
      else
          {
          echo "<script>alert('enter valid password')</script>";
          echo "<meta http-equiv='refresh' content='0;adminlogin.php'/>";
          
          }
    
}
else
{
    header("location:adminlogin.php");
    
}
