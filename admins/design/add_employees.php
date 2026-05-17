<?php
  $conn = new mysqli("localhost", "root", "", "e_commerce");

?>

<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Add employee in DataBase</h6>
</div>

<div class="container mt-5">
  <div class="card shadow-lg border-0">

    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Add New Product</h5>
    </div>

    <div class="card-body">
      <form action="function/doAdd_employee.php" method="post" enctype="multipart/form-data">

        <div class="row g-4">

          <!-- Employee userName -->
          <div class="col-md-6">
            <label class="form-label fw-bold">Employee userName</label>
            <input type="text" name="username" class="form-control" placeholder="Enter Employee userName">
          </div>

          <!-- Password -->
          <div class="col-md-3">
            <label class="form-label fw-bold">Password</label>
            <input type="text" name="password" class="form-control" placeholder="Enter Password">
          </div>

          <!-- pr -->
          <div class="col-md-6 my-3">
            <label class="form-label fw-bold">pr</label>
            <select class="form-select" name="pr">
              <option selected disabled>Select pr</option>
              <?php
                $select_pr = "SELECT * FROM pr";
                $result_pr = $conn->query($select_pr);
                while($row_pr = $result_pr->fetch_assoc())
                {
                  ?>

                  <option value="<?= $row_pr["id"] ?>"><?= $row_pr["name"] ?></option>

                  <?php
                }
              ?>
            </select>
          </div>

          <!-- gender -->
          <div class="col-md-6 my-3">
            <label class="form-label fw-bold">gender</label>
            <select class="form-select" name="gender">
              <option selected disabled>Select gender</option>
              <?php
                $select_gender = "SELECT * FROM gender";
                $result_gender = $conn->query($select_gender);
                while($row_gender = $result_gender->fetch_assoc())
                {
                  ?>

                  <option value="<?= $row_gender["id"] ?>"><?= $row_gender["name"] ?></option>

                  <?php
                }
              ?>
            </select>
          </div>

        </div>

        <!-- Buttons -->
        <div class="mt-4 text-end">
          <button type="submit" class="btn btn-success px-4">Add employee</button>
          <button type="reset" class="btn btn-secondary px-4">Reset</button>
        </div>

      </form>
    </div>

  </div>
</div>