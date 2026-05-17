<?php
    $conn = new mysqli("localhost", "root", "", "e_commerce");

    $id_product = $_GET["id"];

    $select = "SELECT * FROM products WHERE id=$id_product";

    $result = $conn->query($select);

    $row = $result->fetch_assoc();


?>

<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Update Product in DataBase</h6>
</div>

<div class="container mt-5">
  <div class="card shadow-lg border-0">

    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">Update The Product</h5>
    </div>

    <div class="card-body">
      <form action="function/do_update.php?id=<?= $id_product ?>" method="post" enctype="multipart/form-data">

        <div class="row g-4">

          <!-- Product Name -->
          <div class="col-md-6">
            <label class="form-label fw-bold">Product Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter product name" value="<?= $row["name"] ?>">
          </div>

          <!-- Price -->
          <div class="col-md-3">
            <label class="form-label fw-bold">Price</label>
            <input type="number" name="price" class="form-control" placeholder="Enter price" value="<?= $row["price"] ?>">
          </div>

          <!-- Count -->
          <div class="col-md-3">
            <label class="form-label fw-bold">Count</label>
            <input type="number" name="count" class="form-control" placeholder="Quantity" value="<?= $row["count"] ?>">
          </div>

          <!-- Category -->
          <div class="col-md-6 my-3">
            <label class="form-label fw-bold">Category</label>
            <select class="form-select" name="category" value="<?= $row["category"] ?>">
              <!-- <option selected disabled>Select Category</option> -->
              <?php
                $select_category = "SELECT * FROM category";
                $result_category = $conn->query($select_category);
                while($row_category = $result_category->fetch_assoc())
                {
                  ?>

                  <option value="<?= $row_category["id"] ?>" <?php
                    if ($row["category"] == $row_category["id"]) {
                       echo "selected"; 
                    }
                  ?>
                  ><?= $row_category["name"] ?></option>

                  <?php
                }
              ?>
            </select>
          </div>

          <!-- Brand -->
          <div class="col-md-6 my-3">
            <label class="form-label fw-bold">Brand</label>
            <select class="form-select" name="brand">
              <option disabled>Select Brand</option>
              <?php
                $select_brand = "SELECT * FROM brand";
                $result_brand = $conn->query($select_brand);
                while($row_brand = $result_brand->fetch_assoc())
                {
                  ?>

                  <option value="<?= $row_brand["id"] ?>" <?php 
                    if ($row["brand"] == $row_brand["id"]) {
                        echo "selected";
                    }
                  ?>
                  ><?= $row_brand["name"] ?></option>

                  <?php
                }
              ?>
            </select>
          </div>

          <!-- Image -->
          <div class="col-md-12">
            <label class="form-label fw-bold">Product Image</label>
            <input type="file" name="images[]" class="form-control" value="<?= $row["img"] ?>" multiple>
            <?php
              $imgs = json_decode($row["img"], true);

              if ($imgs) {
                  foreach ($imgs as $img) {
                      echo "<img src='product_image/$img' style='width:60px; height:60px; object-fit:cover; margin:15px 2px; border-radius:5px'>";
                  }
              }
            ?>
          </div>

          <!-- Description -->
          <div class="col-12">
            <label class="form-label fw-bold">Description</label>
            <textarea class="form-control" name="desc" rows="4" placeholder="Write product description"><?= $row["dsc"] ?></textarea>
          </div>

        </div>

        <!-- Buttons -->
        <div class="mt-4 text-end">
          <button type="submit" class="btn btn-success px-4">Update Product</button>
          <!-- <button type="reset" class="btn btn-secondary px-4">Reset</button> -->
        </div>

      </form>
    </div>

  </div>
</div>