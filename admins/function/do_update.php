<?php

    // $conn = new mysqli("localhost", "root", "", "e_commerce");

    // $id_product = $_GET["id"];

    // $name = $_POST["name"];
    // $price = $_POST["price"];
    // $count = $_POST["count"];
    // $category = $_POST["category"];
    // $brand = $_POST["brand"];
    // $desc = $_POST["desc"];

    // if ($_FILES["img"]["error"] == 0) {

    //     $img_name = $_FILES["img"]["name"];
    //     $img_tmp = $_FILES["img"]["tmp_name"];
    //     $img_size = $_FILES["img"]["size"];

    //     $img_exp = explode(".", $img_name);
    //     $img_end = end($img_exp);

    //     $extenstion = ["jpg", "png", "gif", "jpeg"];

    //     if (!in_array($img_end, $extenstion)) {
    //         echo "choose the correct image"; 
    //         exit();
    //     }
        
    //     if ($img_size > 3000000) {
    //         echo "file is too large";
    //         exit();
    //     }

    //     $new_name = time().rand(1, 1000000).$img_name;

    //     move_uploaded_file($img_tmp, "../product_image/$new_name");
    

    //     $update = "UPDATE products SET name ='$name', count = $count, img ='$new_name', price = $price,
    //     brand = $brand, category = $category, dsc ='$desc' WHERE id='$id_product'";
    // }
    // else {
    //     $update = "UPDATE products SET name ='$name', count = $count, price = $price,
    //     brand = $brand, category = $category, dsc ='$desc' WHERE id='$id_product'";
    // }

    // $conn->query($update);

    // header("location: ../tables.php");


    $conn = new mysqli("localhost", "root", "", "e_commerce");

    $id_product = $_GET["id"];

    $name = $_POST["name"];
    $price = $_POST["price"];
    $count = $_POST["count"];
    $category = $_POST["category"];
    $brand = $_POST["brand"];
    $desc = $_POST["desc"];
    $images = [];

    if (isset($_FILES["images"]) && $_FILES["images"]["error"][0] == 0) {
        

        for ($i=0; $i < count($_FILES["images"]["name"]); $i++) { 

            $img_name = $_FILES["images"]["name"][$i];
            $img_tmp = $_FILES["images"]["tmp_name"][$i];
            $img_size = $_FILES["images"]["size"][$i];

            $img_exp = explode(".", $img_name);
            $img_end = strtolower(end($img_exp));

            $extenstion = ["jpg", "png", "gif", "jpeg"];

            if (!in_array($img_end, $extenstion)) {
                echo "choose the correct image"; 
                exit();
            }
            
            if ($img_size > 3000000) {
                echo "file is too large";
                exit();
            }

            $new_name = time().rand(1, 1000000).".".$img_end;

            move_uploaded_file($img_tmp, "../product_image/$new_name");

            $images[] = $new_name;
        }

        $images_json = json_encode($images);

        $update = "UPDATE products SET 
            name ='$name', 
            count = $count, 
            img ='$images_json', 
            price = $price,
            brand = $brand, 
            category = $category, 
            dsc ='$desc' 
            WHERE id='$id_product'";

    } else {

        $update = "UPDATE products SET 
            name ='$name', 
            count = $count, 
            price = $price,
            brand = $brand, 
            category = $category, 
            dsc ='$desc' 
            WHERE id='$id_product'";
    }

    $conn->query($update);

    header("location: ../tables.php");
?>