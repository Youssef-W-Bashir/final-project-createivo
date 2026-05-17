<?php

    $conn = new mysqli("localhost", "root", "", "e_commerce");

    $id_employee = $_GET["id"];

    $delete_employee = "DELETE FROM `employee` WHERE id=$id_employee";

    $conn->query($delete_employee);

    header("location: ../employees.php");

    // echo $id_employee;
?>