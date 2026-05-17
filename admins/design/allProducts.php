<!-- ----------------------------------- -->
<?php
    // session_start();

    $conn = new mysqli("localhost", "root", "", "e_commerce");

    $select = "SELECT * FROM products";
    
    $result = $conn->query($select); //كود للتنفيذ فقط 
?>

            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Products in myDataBase</h6>
            </div>

            <!-- <a href="?name=add" class="btn btn-success m-3">Add Product</a> -->

            <?php if ($_SESSION["pr"] == 1 || $_SESSION["pr"] == 2) {
                echo "<a href='?name=add' class='btn btn-success m-3'>Add Product</a>";
            } ?>

            <form action="function/multiple_delete.php" method="POST">

            <table class="table table-bordered table-striped table-hover text-center">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Count</th>
                    <th>Price</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Controls</th>
                    <th>Select</th>
                </tr>

            <?php
            while($row = $result->fetch_assoc()) {
            ?>
                <tr>
                    <td><?= $row["id"] ?></td>
                    <td><?= $row["name"] ?></td>

                    <td>
                    <?php
                        $imgs = json_decode($row["img"], true);
                        if ($imgs) {
                            foreach ($imgs as $img) {
                                echo "<img src='product_image/$img' style='width:60px;height:60px;object-fit:cover;margin:2px;border-radius:5px'>";
                            }
                        }
                    ?>
                    </td>

                    <td><?= $row["count"] ?></td>
                    <td><?= $row["price"] ?></td>

                    <td>
                    <?php
                        $id_brand = $row["brand"];
                        $select_brand = "SELECT * FROM brand WHERE id = '$id_brand'";
                        $result_brand = $conn->query($select_brand);
                        $row_brand = $result_brand->fetch_assoc();
                        echo $row_brand["name"];
                    ?>
                    </td>

                    <td>
                    <?php
                        $id_category = $row["category"];
                        $select_category = "SELECT * FROM category WHERE id = '$id_category'";
                        $result_category = $conn->query($select_category);
                        $row_category = $result_category->fetch_assoc();
                        echo $row_category["name"];
                    ?>
                    </td>

                    <td>
                        <?php 
                            $id = $row["id"];
                            $currentUserPr = $_SESSION["pr"];

                            if ($currentUserPr == 1) {
                                echo "<a href='function/delet_pro.php?id=$id' class='btn btn-danger text-light' style='margin-right: 10px;'>Delete</a>";
                                echo "<a href='?name=update&id=$id' class='btn btn-primary'>Update</a>";
                            } 

                            elseif ($currentUserPr == 2) {
                                echo "<a href='?name=update&id=$id' class='btn btn-primary'>Update</a>";
                            } 

                            elseif ($currentUserPr == 3) {
                                echo "<a href='?name=update&id=$id' class='btn btn-primary'>Update</a>";
                            }

                            else {
                                echo "<span class='text-muted'>There are no Permissions</span>";
                            }

                            // elseif ($_SESSION["pr"] == 2) {
                                        
                            //     // echo "<a href='?name=update&id=$id' class='btn btn-primary text-light'><button disabled>Update</button></a>";
                            //     // echo "<button disabled><a href='?name=update&id=$id' class='btn btn-primary text-light'>Update</a></button>";
                                
                            // }
                            // else {
                                
                            //     // echo "<button disabled><a href='?name=update&id=$id' class='btn btn-primary text-light'>Update</a></button>";
                                
                            // }
                        ?>
                        <!-- <a href='?name=update&id=<?= $row["id"] ?>' class='btn btn-primary'> update </a> -->
                    </td>

                    <td>
                        <?php 

                            if ($currentUserPr == 1) {

                                echo "<input type='checkbox' name='ids[]' value='$id'>";

                            } 
                            
                            else {
                                echo "<input type='checkbox' disabled>";
                            }

                        ?>
                    </td>
                </tr>
            <?php } ?>

            </table>

            <?php
                if (@$currentUserPr == 1) {
                    echo "<button type='button' class='btn btn-danger m-3' data-toggle='modal' data-target='#deleteModal'>Delete Selected</button>";
                }
                else {
                    echo "<button type='button' class='btn btn-danger m-3' data-toggle='modal' data-target='#deleteModal' disabled>Del Not Allowed </button>";
                }
            ?>

            <!-- Popup -->
            <div class="modal fade" id="deleteModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                </div>

                <div class="modal-body">
                    Are you sure you want to delete selected products?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </div>

                </div>
            </div>
            </div>

            </form>