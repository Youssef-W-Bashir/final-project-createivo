<?php

    $conn = new mysqli("localhost", "root", "", "e_commerce");
    
    $name = $_POST["name"];
    $price = $_POST["price"];
    $count = $_POST["count"];
    $category = $_POST["category"];
    $brand = $_POST["brand"];
    $desc = $_POST["desc"];
    
    // echo "<pre>";
    //     print_r($_FILES);
    // echo "</pre>";

    $images = [];

    for ($i=0; $i < count($_FILES["images"]["name"]); $i++) { 
        $img_name = $_FILES["images"]["name"][$i];
        $img_tmp = $_FILES["images"]["tmp_name"][$i];
        $img_size = $_FILES["images"]["size"][$i];

        $img_exp = explode(".", $img_name);
        $img_end = end($img_exp);

        $extenstion = ["jpg", "png", "gif", "jpeg", "webp"];

        if (!in_array($img_end, $extenstion)) {
            echo "choose the correct image"; 
            exit();
        }
        
        if ($img_size > 3000000) {
            echo "file is too large";
            exit();
        }

        $new_name = "product_".time().rand(1,10000).".".$img_end;

        move_uploaded_file($img_tmp, "../product_image/$new_name");

        $images[] = $new_name;


    }

    $images_json = json_encode($images);
    
    // exit();

    $insert = "INSERT INTO `products`(`name`, `count`, `img`, `price`, `brand`, `category`, `dsc`) 
    VALUES ('$name',$count,'$images_json',$price,$brand,$category,'$desc')";

    $conn->query($insert);

    header("location: ../tables.php");
?>