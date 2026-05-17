<?php

$conn = new mysqli("localhost", "root", "", "e_commerce");

if (isset($_POST["ids"])) {

    $ids = $_POST["ids"];

    $ids_str = "";

    for ($i = 0; $i < count($ids); $i++) {

        if ($i == count($ids) - 1) {
            $ids_str .= $ids[$i];
        } else {
            $ids_str .= $ids[$i] . ",";
        }
    }

    $delete = "DELETE FROM products WHERE id IN ($ids_str)";
    $conn->query($delete);
}

header("location: ../tables.php");

?>