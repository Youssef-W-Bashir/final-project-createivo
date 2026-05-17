<?php
    session_start();

    $user_id = $_SESSION["login"];
    $pro_id = $_GET["pro_id"];

    $conn = new mysqli("localhost", "root", "", "e_commerce");

    $select = "SELECT * FROM cart WHERE user_id = $user_id AND pro_id = $pro_id";
    $result = $conn->query($select);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        $quantity = $row["quantity"] + 1;

        $row_id = $row["id"];

        $update = "UPDATE cart SET quantity = $quantity WHERE id = $row_id";

        $conn->query($update);

    } 

    else {
        $insert = "INSERT INTO cart(user_id, pro_id, quantity) VALUES ($user_id, $pro_id, 1)";

        $conn->query($insert);
    }

    $page = $_GET["page"];

    if ($page == "shop") {
        header("location: ../shop.php?pro=all&category_side=&brand_side=");
    }
    else {
        header("location: ../index.php");
    }
?>