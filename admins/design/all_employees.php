<?php
    // session_start();

    $conn = new mysqli("localhost", "root", "", "e_commerce");

    $select = "SELECT * FROM employee";
    
    $result = $conn->query($select); //كود للتنفيذ فقط 

?>

            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Employees in myDataBase</h6>
            </div>

            <?php 
                
                if ($_SESSION["pr"] == 1) {
                    
                    echo "<a href='?name=add' class='btn btn-success m-3'>Add employee</a>";
                    
                }
            ?>
            <!-- <a href="?name=add" class="btn btn-success m-3">Add employee</a> -->

            <table class="table table-bordered table-striped table-hover">
                <tr class="text-center">
                    <th>ID</th>
                    <th>userName</th>
                    <th>Password</th>
                    <th>Permissions</th>
                    <th>Gender</th>
                    <th>Controls</th>
                </tr>

            <?php
                while($row = $result->fetch_assoc())
                { 
                    ?>
                    <tr>
                        <td><?= $row["id"] ?></td>
                        <td>
                            <?php 
                                if ($row["username"] == $_SESSION["login"]) {
                                    echo "<img src='./img/pngegg.png' alt='علامه التوثيق' width='25px'>";
                                }
                                echo $row["username"] 
                            ?>
                            
                        </td>
                        <td><?= $row["password"] ?></td>
                        <td><?php
                            $id_pr = $row["pr"];
                            $select_pr = "SELECT * FROM pr WHERE id = '$id_pr'";
                            $result_pr = $conn->query($select_pr);
                            $row_pr = $result_pr->fetch_assoc();
                            echo $row_pr["name"];
                        ?></td>
                        <td><?php
                            $id_gender = $row["gender"];
                            $select_gender = "SELECT * FROM gender WHERE id = '$id_gender'";
                            $result_gender = $conn->query($select_gender);
                            $row_gender = $result_gender->fetch_assoc();
                            echo $row_gender["name"];
                        ?></td>
                        <td>
                            <?php 
                                $id = $row["id"];
                                $currentUserPr = $_SESSION["pr"];
                                $employeePr = $row["pr"];

                                if ($currentUserPr == 1) {
                                    echo "<a href='function/delete_employee.php?id=$id' class='btn btn-danger text-light' style='margin-right: 10px;'>Delete</a>";
                                    echo "<a href='?name=update&id=$id' class='btn btn-primary'>Update</a>";

                                } 
                                elseif ($currentUserPr == 2 && $employeePr != 1) {
                                    echo "<a href='function/delete_employee.php?id=$id' class='btn btn-danger text-light' style='margin-right: 10px;'>Delete</a>";
                                    echo "<a href='?name=update&id=$id' class='btn btn-primary'>Update</a>";

                                } 
                                elseif ($currentUserPr == 3 && $employeePr == 3) {
                                    echo "<a href='function/delete_employee.php?id=$id' class='btn btn-danger text-light' style='margin-right: 10px;'>Delete</a>";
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
                            
                        </td>
                    </tr>
                    <?php
                }
            ?>
            </table>