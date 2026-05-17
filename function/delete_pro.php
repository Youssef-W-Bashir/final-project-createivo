<?php
    $conn = new mysqli("localhost", "root", "", "e_commerce");

    $id_pro = $_GET["id"];

    $delete_pro = "DELETE FROM cart WHERE id=$id_pro";

    $conn->query($delete_pro);

    header("location: ../cart.php");
?>