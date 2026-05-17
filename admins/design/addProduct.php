<?php
  $conn = new mysqli("localhost", "root", "", "e_commerce");

?>

<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Add Product in DataBase</h6>
</div>

<div class="container mt-5">
  <div class="card shadow-lg border-0">

    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Add New Product</h5>
    </div>

    <div class="card-body">
      <form action="function/do_add.php" method="post" enctype="multipart/form-data">

        <div class="row g-4">

          <!-- Product Name -->
          <div class="col-md-6">
            <label class="form-label fw-bold">Product Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter product name">
          </div>

          <!-- Price -->
          <div class="col-md-3">
            <label class="form-label fw-bold">Price</label>
            <input type="number" name="price" class="form-control" placeholder="Enter price">
          </div>

          <!-- Count -->
          <div class="col-md-3">
            <label class="form-label fw-bold">Count</label>
            <input type="number" name="count" class="form-control" placeholder="Quantity">
          </div>

          <!-- Category -->
          <div class="col-md-6 my-3">
            <label class="form-label fw-bold">Category</label>
            <select class="form-select" name="category">
              <option selected disabled>Select Category</option>
              <?php
                $select_category = "SELECT * FROM category";
                $result_category = $conn->query($select_category);
                while($row_category = $result_category->fetch_assoc())
                {
                  ?>

                  <option value="<?= $row_category["id"] ?>"><?= $row_category["name"] ?></option>

                  <?php
                }
              ?>
            </select>
          </div>

          <!-- Brand -->
          <div class="col-md-6 my-3">
            <label class="form-label fw-bold">Brand</label>
            <select class="form-select" name="brand">
              <option selected disabled>Select Brand</option>
              <?php
                $select_brand = "SELECT * FROM brand";
                $result_brand = $conn->query($select_brand);
                while($row_brand = $result_brand->fetch_assoc())
                {
                  ?>

                  <option value="<?= $row_brand["id"] ?>"><?= $row_brand["name"] ?></option>

                  <?php
                }
              ?>
            </select>
          </div>

          <!-- Image -->
          <div class="col-md-12">
            <label class="form-label fw-bold">Product Image</label>
            <input type="file" name="images[]" class="form-control" multiple>
          </div>

          <!-- Description -->
          <div class="col-12">
            <label class="form-label fw-bold">Description</label>
            <textarea class="form-control" name="desc" rows="4" placeholder="Write product description"></textarea>
          </div>

        </div>

        <!-- Buttons -->
        <div class="mt-4 text-end">
          <button type="submit" class="btn btn-success px-4">Add Product</button>
          <button type="reset" class="btn btn-secondary px-4">Reset</button>
        </div>

      </form>
    </div>

  </div>
</div>