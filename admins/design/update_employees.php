<?php
    $conn = new mysqli("localhost", "root", "", "e_commerce");

    $id_employee = $_GET["id"];

    $select = "SELECT * FROM employee WHERE id=$id_employee";

    $result = $conn->query($select);

    $row = $result->fetch_assoc();


?>

<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Update employee in DataBase</h6>
</div>

<div class="container mt-5">
  <div class="card shadow-lg border-0">

    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Update The employee</h5>
    </div>

    <div class="card-body">
      <form action="function/doUpdate_employee.php?id=<?= $id_employee ?>" method="post" enctype="multipart/form-data">

        <div class="row g-4">

          <!-- Employee userName -->
          <div class="col-md-6">
            <label class="form-label fw-bold">Employee userName</label>
            <input type="text" name="employeeUserName" class="form-control" placeholder="Enter Employee userName" value="<?= $row["username"] ?>">
          </div>

          <!-- Password -->
          <div class="col-md-3">
            <label class="form-label fw-bold">Password</label>
            <input type="text" name="password" class="form-control" placeholder="Enter Password" value="<?= $row["password"] ?>">
          </div>

          <!-- pr -->
          <div class="col-md-6 my-3">
            <label class="form-label fw-bold">pr</label>
            <select class="form-select" name="pr" value="<?= $row["pr"] ?>">
              <option selected disabled>Select pr</option>
              <?php
                $currentUserPr = $_SESSION["pr"]; // صلاحية المستخدم الحالي

                $select_pr = "SELECT * FROM pr WHERE id >= $currentUserPr"; // جلب فقط اللي أقل أو يساوي صلاحيتك
                $result_pr = $conn->query($select_pr);

                while($row_pr = $result_pr->fetch_assoc()) {
                ?>
                    <option value="<?= $row_pr["id"] ?>"
                        <?php if ($row["pr"] == $row_pr["id"]) echo "selected"; ?>>
                        <?= $row_pr["name"] ?>
                    </option>
                <?php
                }
              ?>
            </select>
          </div>

          <!-- gender -->
          <div class="col-md-6 my-3">
            <label class="form-label fw-bold">gender</label>
            <select class="form-select" name="gender">
              <option disabled>Select gender</option>
              <?php
                $select_gender = "SELECT * FROM gender";
                $result_gender = $conn->query($select_gender);
                while($row_gender = $result_gender->fetch_assoc())
                {
                  ?>

                  <option value="<?= $row_gender["id"] ?>" <?php 
                    if ($row["gender"] == $row_gender["id"]) {
                        echo "selected";
                    }
                  ?>
                  ><?= $row_gender["name"] ?></option>

                  <?php
                }
              ?>
            </select>
          </div>

        </div>

        <!-- Buttons -->
        <div class="mt-4 text-end">
          <button type="submit" class="btn btn-success px-4">Update data</button>
          <button type="reset" class="btn btn-secondary px-4">Reset</button>
        </div>

      </form>
    </div>

  </div>
</div>