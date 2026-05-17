<?php

    $conn = new mysqli("localhost", "root", "", "e_commerce");
    
    // exit();
    $username_employee = $_POST["username"];
    $password = $_POST["password"];
    $pr = $_POST["pr"];
    $gender = $_POST["gender"];

    // echo "<pre>";
    //     print_r($_POST);
    //     print_r($_FILES);
    // echo "</pre>";

    $insert = "INSERT INTO employee(username, password, pr, gender) 
    VALUES ('$username_employee','$password',$pr,$gender)";

    $conn->query($insert);

    header("location: ../employees.php");
?>