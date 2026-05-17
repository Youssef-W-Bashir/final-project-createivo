<?php

    $conn = new mysqli("localhost", "root", "", "e_commerce");

    $id_employee = $_GET["id"];

    $employeeUserName = $_POST["employeeUserName"];
    $password = $_POST["password"];
    $pr = $_POST["pr"];
    $gender = $_POST["gender"];


    $update = "UPDATE employee SET username ='$employeeUserName', password ='$password', pr = $pr, gender = $gender WHERE id='$id_employee'";


    $conn->query($update);

    header("location: ../employees.php");
?>