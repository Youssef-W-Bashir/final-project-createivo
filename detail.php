<?php
  include("includes/navBar.php");

  $id = $_GET["id"];

  $select = "SELECT * FROM products WHERE id = $id";
  $result = $conn->query($select);
  $row = $result->fetch_assoc();
?>
<!--  Modal -->
<div class="modal fade" id="productView" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-body p-0">
        <div class="row align-items-stretch">
          <div class="col-lg-6 p-lg-0"><a class="product-view d-block h-100 bg-cover bg-center"
              style="background: url(img/product-5.jpg)" href="img/product-5.jpg" data-lightbox="productview"
              title="Red digital smartwatch"></a><a class="d-none" href="img/product-5-alt-1.jpg"
              title="Red digital smartwatch" data-lightbox="productview"></a><a class="d-none"
              href="img/product-5-alt-2.jpg" title="Red digital smartwatch" data-lightbox="productview"></a></div>
          <div class="col-lg-6">
            <button class="close p-4" type="button" data-dismiss="modal" aria-label="Close"><span
                aria-hidden="true">×</span></button>
            <div class="p-5 my-md-4">
              <ul class="list-inline mb-2">
                <li class="list-inline-item m-0"><i class="fas fa-star small text-warning"></i></li>
                <li class="list-inline-item m-0"><i class="fas fa-star small text-warning"></i></li>
                <li class="list-inline-item m-0"><i class="fas fa-star small text-warning"></i></li>
                <li class="list-inline-item m-0"><i class="fas fa-star small text-warning"></i></li>
                <li class="list-inline-item m-0"><i class="fas fa-star small text-warning"></i></li>
              </ul>
              <h2 class="h4">fgdfgrdgrt</h2>
              <p class="text-muted">$250</p>
              <p class="text-small mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. In ut ullamcorper leo,
                eget euismod orci. Cum sociis natoque penatibus et magnis dis parturient montes nascetur ridiculus mus.
                Vestibulum ultricies aliquam convallis.</p>
              <div class="row align-items-stretch mb-4">
                <div class="col-sm-7 pr-sm-0">
                  <div class="border d-flex align-items-center justify-content-between py-1 px-3"><span
                      class="small text-uppercase text-gray mr-4 no-select">Quantity</span>
                    <div class="quantity">
                      <button class="dec-btn p-0"><i class="fas fa-caret-left"></i></button>
                      <input class="form-control border-0 shadow-0 p-0" type="text" value="1">
                      <button class="inc-btn p-0"><i class="fas fa-caret-right"></i></button>
                    </div>
                  </div>
                </div>
                <div class="col-sm-5 pl-sm-0"><a
                    class="btn btn-dark btn-sm btn-block h-100 d-flex align-items-center justify-content-center px-0"
                    href="cart.php">Add to cart</a></div>
              </div><a class="btn btn-link text-dark p-0" href="#"><i class="far fa-heart mr-2"></i>Add to wish list</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<section class="py-5">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-6">
        <!-- PRODUCT SLIDER-->
        <div class="row m-sm-0">
          <div class="col-sm-2 p-sm-0 order-2 order-sm-1 mt-2 mt-sm-0">
            <div class="owl-thumbs d-flex flex-row flex-sm-column" data-slider-id="1">

              <?php
                      $imgs = json_decode($row["img"], true);
                      foreach($imgs as $img){
                        ?>

              <div class="owl-thumb-item flex-fill mb-2 mr-2 mr-sm-0"><img style="height:90px; width:100%;"
                  src="admins/product_image/<?= $img ?>" alt="..."></div>

              <?php
                      }
                    ?>

            </div>
          </div>
          <div class="col-sm-10 order-1 order-sm-2">
            <div class="owl-carousel product-slider" data-slider-id="1">

              <?php
                $i=1;
              foreach($imgs as $img){
                ?>

                <a class="d-block" href="admins/product_image/<?= $img ?>" data-lightbox="product" title="Product item <?= $i ?>">
                  <img class="img-fluid" src="admins/product_image/<?= $img ?>" alt="..." style="height:550px; width:90%;">
                </a>

                <?php
                $i=$i+1;
              }
              ?>
              
              <!-- <a class="d-block" href="img/product-detail-2.jpg" data-lightbox="product" title="Product item 2">
                <img class="img-fluid" src="img/product-detail-2.jpg" alt="...">
              </a>
              <a class="d-block" href="img/product-detail-3.jpg" data-lightbox="product" title="Product item 3">
                <img class="img-fluid" src="img/product-detail-3.jpg" alt="...">
              </a>
              <a class="d-block" href="img/product-detail-4.jpg" data-lightbox="product" title="Product item 4">
                <img class="img-fluid" src="img/product-detail-4.jpg" alt="..."> -->
              </a>
            </div>
          </div>
        </div>
      </div>
      <!-- PRODUCT DETAILS-->
      <div class="col-lg-6">
        <ul class="list-inline mb-2">
          <li class="list-inline-item m-0"><i class="fas fa-star small text-warning"></i></li>
          <li class="list-inline-item m-0"><i class="fas fa-star small text-warning"></i></li>
          <li class="list-inline-item m-0"><i class="fas fa-star small text-warning"></i></li>
          <li class="list-inline-item m-0"><i class="fas fa-star small text-warning"></i></li>
          <li class="list-inline-item m-0"><i class="fas fa-star small text-warning"></i></li>
        </ul>
        <h1>
          <?= $row["name"] ?>
        </h1>
        <p class="text-muted lead">$
          <?= $row["price"] ?>
        </p>
        <p class="text-small mb-4">
          <?= $row["dsc"] ?>
        </p>
        <div class="row align-items-stretch mb-4">
          <div class="col-sm-5 pr-sm-0">
            <div class="border d-flex align-items-center justify-content-between py-1 px-3 bg-white border-white"><span
                class="small text-uppercase text-gray mr-4 no-select">Quantity</span>
              <div class="quantity">
                <button class="dec-btn p-0"><i class="fas fa-caret-left"></i></button>
                <input class="form-control border-0 shadow-0 p-0" type="text" value="1">
                <button class="inc-btn p-0"><i class="fas fa-caret-right"></i></button>
              </div>
            </div>
          </div>
          <div class="col-sm-3 pl-sm-0"><a
              class="btn btn-dark btn-sm btn-block h-100 d-flex align-items-center justify-content-center px-0"
              href="cart.php">Add to cart</a></div>
        </div><a class="btn btn-link text-dark p-0 mb-4" href="#"><i class="far fa-heart mr-2"></i>Add to wish
          list</a><br>
        <ul class="list-unstyled small d-inline-block">
          <li class="px-3 py-1 mb-1 bg-white"><strong class="text-uppercase">Count:</strong><span
              class="ml-2 text-muted">
              <?= $row["count"] ?>
            </span></li>
          <li class="px-3 py-1 mb-1 bg-white"><strong class="text-uppercase">Availability:</strong><span
              class="ml-2 text-muted">
              <?php
                if ($row["count"] > 0) {
                  echo "in Stock";
                }
                else {
                  echo "out of stock";
                }
              ?>
            </span></li>
          <li class="px-3 py-1 mb-1 bg-white text-muted"><strong class="text-uppercase text-dark">Category:
            </strong><a class="reset-anchor ml-2" href="#">
              <?php
                    $id_category = $row["category"];
                    $select_category = "SELECT * FROM category WHERE id = $id_category";
                    $result_category = $conn->query($select_category);
                    $row_category = $result_category->fetch_assoc();
                    echo $row_category["name"];
                  ?>
            </a></li>
          <li class="px-3 py-1 mb-1 bg-white text-muted"><strong class="text-uppercase text-dark">Brand:
            </strong><a class="reset-anchor ml-2" href="#">
              <?php
                    $id_brand = $row["brand"];
                    $select_brand = "SELECT * FROM brand WHERE id = $id_brand";
                    $result_brand = $conn->query($select_brand);
                    $row_brand = $result_brand->fetch_assoc();
                    echo $row_brand["name"];

                    $old_view = $row["views"];
                    $new_view = $old_view + 1;

                    $update = "UPDATE products SET views = '$new_view' WHERE id = $id";
                    $conn->query($update);
                  ?>
            </a></li>
          <li class="px-3 py-1 mb-1 bg-white text-muted"><strong class="text-uppercase text-dark">Views:
            </strong><a class="reset-anchor ml-2" href="#">
              <?= $new_view ?>
            </a></li>
        </ul>
      </div>
    </div>
    <!-- DETAILS TABS-->
    <ul class="nav nav-tabs border-0" id="myTab" role="tablist">
      <li class="nav-item"><a class="nav-link active" id="description-tab" data-toggle="tab" href="#description"
          role="tab" aria-controls="description" aria-selected="true">Description</a></li>
      <li class="nav-item"><a class="nav-link" id="reviews-tab" data-toggle="tab" href="#reviews" role="tab"
          aria-controls="reviews" aria-selected="false">Reviews</a></li>
    </ul>
    <div class="tab-content mb-5" id="myTabContent">
      <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
        <div class="p-4 p-lg-5 bg-white">
          <h6 class="text-uppercase">Product description </h6>
          <p class="text-muted text-small mb-0">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
            tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation
            ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
            velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in
            culpa qui officia deserunt mollit anim id est laborum.</p>
        </div>
      </div>
      <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
        <div class="p-4 p-lg-5 bg-white">
          <div class="row">
            <div class="col-lg-8">
              <div class="media mb-3"><img class="rounded-circle" src="img/customer-1.png" alt="" width="50">
                <div class="media-body ml-3">
                  <h6 class="mb-0 text-uppercase">Jason Doe</h6>
                  <p class="small text-muted mb-0 text-uppercase">20 May 2020</p>
                  <ul class="list-inline mb-1 text-xs">
                    <li class="list-inline-item m-0"><i class="fas fa-star text-warning"></i></li>
                    <li class="list-inline-item m-0"><i class="fas fa-star text-warning"></i></li>
                    <li class="list-inline-item m-0"><i class="fas fa-star text-warning"></i></li>
                    <li class="list-inline-item m-0"><i class="fas fa-star text-warning"></i></li>
                    <li class="list-inline-item m-0"><i class="fas fa-star-half-alt text-warning"></i></li>
                  </ul>
                  <p class="text-small mb-0 text-muted">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do
                    eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>
              </div>
              <div class="media"><img class="rounded-circle" src="img/customer-2.png" alt="" width="50">
                <div class="media-body ml-3">
                  <h6 class="mb-0 text-uppercase">Jason Doe</h6>
                  <p class="small text-muted mb-0 text-uppercase">20 May 2020</p>
                  <ul class="list-inline mb-1 text-xs">
                    <li class="list-inline-item m-0"><i class="fas fa-star text-warning"></i></li>
                    <li class="list-inline-item m-0"><i class="fas fa-star text-warning"></i></li>
                    <li class="list-inline-item m-0"><i class="fas fa-star text-warning"></i></li>
                    <li class="list-inline-item m-0"><i class="fas fa-star text-warning"></i></li>
                    <li class="list-inline-item m-0"><i class="fas fa-star-half-alt text-warning"></i></li>
                  </ul>
                  <p class="text-small mb-0 text-muted">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do
                    eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- RELATED PRODUCTS-->
    <h2 class="h5 text-uppercase mb-4">Related products</h2>
    <div class="row">

      <?php 
            $select = "SELECT * FROM products WHERE category = $id_category order by price DESC limit 4";
            $result = $conn->query($select);
            
            while ($row = $result->fetch_assoc())
              
            {
              ?>
      <!-- PRODUCT-->
      <div class="col-xl-3 col-lg-4 col-sm-6">
        <div class="product text-center">
          <div class="position-relative mb-3">
            <div class="badge text-white badge-"></div><a class="d-block" href="detail.php?id=<?= $row["id"] ?>"><img
                class="img-fluid w-100" style="height:350px;" src="admins/product_image/<?php 
                
                $imgs = json_decode($row["img"], true);
                echo $imgs[0];
                
                ?>" style="width:100%; height:250px;" alt="..."></a>
            <div class="product-overlay">
              <ul class="mb-0 list-inline">
                <li class="list-inline-item m-0 p-0"><a class="btn btn-sm btn-outline-dark" href="#"><i
                      class="far fa-heart"></i></a></li>
                <li class="list-inline-item m-0 p-0"><a class="btn btn-sm btn-dark"
                    href="<?= isset($_SESSION['login']) 
                        ? 'function/add_to_cart.php?page=shop&pro_id=' . $row['id'] 
                        : 'login.php' ?>">
                    Add to cart
                  </a>
                </li>
                <li class="list-inline-item mr-0"><a class="btn btn-sm btn-outline-dark" href="#productView"
                    data-toggle="modal"><i class="fas fa-expand"></i></a></li>
              </ul>
            </div>
          </div>
          <h6> <a class="reset-anchor" href="detail.php?id=<?= $row["id"] ?>">
              <?= $row["name"] ?>
            </a></h6>
          <p class="small text-muted">$
            <?= $row["price"] ?>
          </p>
        </div>
      </div>
      <?php
            }
          ?>
    </div>
  </div>
</section>
<footer class="bg-dark text-white">
  <div class="container py-4">
    <div class="row py-5">
      <div class="col-md-4 mb-3 mb-md-0">
        <h6 class="text-uppercase mb-3">Customer services</h6>
        <ul class="list-unstyled mb-0">
          <li><a class="footer-link" href="#">Help &amp; Contact Us</a></li>
          <li><a class="footer-link" href="#">Returns &amp; Refunds</a></li>
          <li><a class="footer-link" href="#">Online Stores</a></li>
          <li><a class="footer-link" href="#">Terms &amp; Conditions</a></li>
        </ul>
      </div>
      <div class="col-md-4 mb-3 mb-md-0">
        <h6 class="text-uppercase mb-3">Company</h6>
        <ul class="list-unstyled mb-0">
          <li><a class="footer-link" href="#">What We Do</a></li>
          <li><a class="footer-link" href="#">Available Services</a></li>
          <li><a class="footer-link" href="#">Latest Posts</a></li>
          <li><a class="footer-link" href="#">FAQs</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h6 class="text-uppercase mb-3">Social media</h6>
        <ul class="list-unstyled mb-0">
          <li><a class="footer-link" href="#">Twitter</a></li>
          <li><a class="footer-link" href="#">Instagram</a></li>
          <li><a class="footer-link" href="#">Tumblr</a></li>
          <li><a class="footer-link" href="#">Pinterest</a></li>
        </ul>
      </div>
    </div>
    <div class="border-top pt-4" style="border-color: #1d1d1d !important">
      <div class="row">
        <div class="col-lg-6">
          <p class="small text-muted mb-0">&copy; 2020 All rights reserved.</p>
        </div>
        <div class="col-lg-6 text-lg-right">
          <p class="small text-muted mb-0">Template designed by <a class="text-white reset-anchor"
              href="https://bootstraptemple.com/p/bootstrap-ecommerce">Bootstrap Temple</a></p>
        </div>
      </div>
    </div>
  </div>
</footer>
<!-- JavaScript files-->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/lightbox2/js/lightbox.min.js"></script>
<script src="vendor/nouislider/nouislider.min.js"></script>
<script src="vendor/bootstrap-select/js/bootstrap-select.min.js"></script>
<script src="vendor/owl.carousel2/owl.carousel.min.js"></script>
<script src="vendor/owl.carousel2.thumbs/owl.carousel2.thumbs.min.js"></script>
<script src="js/front.js"></script>
<script>
  // ------------------------------------------------------- //
  //   Inject SVG Sprite - 
  //   see more here 
  //   https://css-tricks.com/ajaxing-svg-sprite/
  // ------------------------------------------------------ //
  function injectSvgSprite(path) {

    var ajax = new XMLHttpRequest();
    ajax.open("GET", path, true);
    ajax.send();
    ajax.onload = function (e) {
      var div = document.createElement("div");
      div.className = 'd-none';
      div.innerHTML = ajax.responseText;
      document.body.insertBefore(div, document.body.childNodes[0]);
    }
  }
  // this is set to BootstrapTemple website as you cannot 
  // inject local SVG sprite (using only 'icons/orion-svg-sprite.svg' path)
  // while using file:// protocol
  // pls don't forget to change to your domain :)
  //  injectSvgSprite('https://bootstraptemple.com/files/icons/orion-svg-sprite.svg'); 

</script>
<!-- FontAwesome CSS - loading as last, so it doesn't block rendering-->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css"
  integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
</div>
</body>

</html>