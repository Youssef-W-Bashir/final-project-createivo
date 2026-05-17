<?php
  include("includes/navBar.php");

$sorting = isset($_GET['sorting']) ? $_GET['sorting'] : 'default';

switch($sorting){
    case "low-high":
        $order_by = "ORDER BY price ASC";
        break;
    case "high-low":
        $order_by = "ORDER BY price DESC";
        break;
    case "popularity":
        $order_by = "ORDER BY views DESC";
        break;
    default:
        $order_by = "ORDER BY id DESC";
}


  if (isset($_GET['brand_id'])) {
      $brand_id = $_GET['brand_id'];
      $count_query = "SELECT COUNT(*) as total FROM products WHERE brand = $brand_id";
  } 
  elseif (isset($_GET['category_id'])) {
      $category_id = $_GET['category_id'];
      $count_query = "SELECT COUNT(*) as total FROM products WHERE category = $category_id";
  } 
  else {
      $count_query = "SELECT COUNT(*) as total FROM products";
  }

  $result_count = $conn->query($count_query);
  $row_count = $result_count->fetch_assoc();
  $num_pro = $row_count['total'];

  $num_page = ceil($num_pro / 6);


  if ($num_page < 1) {
      $num_page = 1;
  }

  $page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;

  if ($page < 1) $page = 1;
  if ($page > $num_page) $page = $num_page;

  $offset = ($page - 1) * 6;


if (isset($_GET['brand_id'])) {
  $brand_id = (int)$_GET['brand_id'];
  $select = "SELECT * FROM products WHERE brand = $brand_id $order_by LIMIT 6 OFFSET $offset";
} 
elseif (isset($_GET['category_id'])) {
    $category_id = (int)$_GET['category_id'];
    $select = "SELECT * FROM products WHERE category = $category_id $order_by LIMIT 6 OFFSET $offset";
} 
else {
    $select = "SELECT * FROM products $order_by LIMIT 6 OFFSET $offset";
}


  $result = $conn->query($select);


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
              <h2 class="h4">Red digital smartwatch</h2>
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
<div class="container">
  <!-- HERO SECTION-->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="row px-4 px-lg-5 py-lg-4 align-items-center">
        <div class="col-lg-6">
          <h1 class="h2 text-uppercase mb-0">Shop</h1>
        </div>
        <div class="col-lg-6 text-lg-right">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-lg-end mb-0 px-0">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Shop</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </section>
  <section class="py-5">
    <div class="container p-0">
      <div class="row">
        <!-- SHOP SIDEBAR-->
        <div class="col-lg-3 order-2 order-lg-1">
          <h5 class="text-uppercase mb-4">Categories</h5>

          <a href="shop.php?pro=all&category_side=&brand_side=" class="py-2 px-4 <?= isset($_GET["pro"]) ? "bg-primary" : "bg-dark" ?> text-white mb-3 d-block">
            <strong>All Categories</strong>
          </a>

          <?php

            $select_cat = "SELECT * FROM category";
            $result_cat = $conn->query($select_cat);

            while ($row_cat = $result_cat->fetch_assoc()) {
              ?>
                <a href="shop.php?category_id=<?= $row_cat['id'] ?>&category_side=<?= $row_cat['id'] ?>&brand_side=" class="py-2 px-4 <?= $_GET["category_side"] == $row_cat['id'] ? "bg-primary" : "bg-dark" ?> text-white mb-3 d-block">
                    <strong><?= $row_cat['name'] ?></strong>
                </a>

                <ul class="list-unstyled small text-muted pl-lg-4 font-weight-normal">
                  <?php

                    $id_cat = $row_cat['id'];

                    $select_brand = "SELECT * FROM brand WHERE category = $id_cat";
                    $result_brand = $conn->query($select_brand);


                    while($row_brand = $result_brand->fetch_assoc()){
                  ?>
                      <li class="mb-2">
                        <a class="reset-anchor <?= $_GET["brand_side"] == $row_brand['name'] ? "text-primary" : "" ?>" href="shop.php?brand_id=<?= $row_brand['id'] ?>&category_side=<?= $row_cat['id'] ?>&brand_side=<?= $row_brand['name'] ?>">
                          <?= $row_brand['name'] ?>
                        </a>
                      </li>
                    <?php
                   } 
                  ?>

                </ul>

              <?php 
              } 
            ?>
          
          <h6 class="text-uppercase mb-4">Price range</h6>
          <div class="price-range pt-4 mb-5">
            <div id="range"></div>
            <div class="row pt-2">
              <div class="col-6"><strong class="small font-weight-bold text-uppercase">From</strong></div>
              <div class="col-6 text-right"><strong class="small font-weight-bold text-uppercase">To</strong></div>
            </div>
          </div>
          <h6 class="text-uppercase mb-3">Show only</h6>
          <div class="custom-control custom-checkbox mb-1">
            <input class="custom-control-input" id="customCheck1" type="checkbox">
            <label class="custom-control-label text-small" for="customCheck1">Returns Accepted</label>
          </div>
          <div class="custom-control custom-checkbox mb-1">
            <input class="custom-control-input" id="customCheck2" type="checkbox">
            <label class="custom-control-label text-small" for="customCheck2">Returns Accepted</label>
          </div>
          <div class="custom-control custom-checkbox mb-1">
            <input class="custom-control-input" id="customCheck3" type="checkbox">
            <label class="custom-control-label text-small" for="customCheck3">Completed Items</label>
          </div>
          <div class="custom-control custom-checkbox mb-1">
            <input class="custom-control-input" id="customCheck4" type="checkbox">
            <label class="custom-control-label text-small" for="customCheck4">Sold Items</label>
          </div>
          <div class="custom-control custom-checkbox mb-1">
            <input class="custom-control-input" id="customCheck5" type="checkbox">
            <label class="custom-control-label text-small" for="customCheck5">Deals &amp; Savings</label>
          </div>
          <div class="custom-control custom-checkbox mb-4">
            <input class="custom-control-input" id="customCheck6" type="checkbox">
            <label class="custom-control-label text-small" for="customCheck6">Authorized Seller</label>
          </div>
          <h6 class="text-uppercase mb-3">Buying format</h6>
          <div class="custom-control custom-radio">
            <input class="custom-control-input" id="customRadio1" type="radio" name="customRadio">
            <label class="custom-control-label text-small" for="customRadio1">All Listings</label>
          </div>
          <div class="custom-control custom-radio">
            <input class="custom-control-input" id="customRadio2" type="radio" name="customRadio">
            <label class="custom-control-label text-small" for="customRadio2">Best Offer</label>
          </div>
          <div class="custom-control custom-radio">
            <input class="custom-control-input" id="customRadio3" type="radio" name="customRadio">
            <label class="custom-control-label text-small" for="customRadio3">Auction</label>
          </div>
          <div class="custom-control custom-radio">
            <input class="custom-control-input" id="customRadio4" type="radio" name="customRadio">
            <label class="custom-control-label text-small" for="customRadio4">Buy It Now</label>
          </div>
        </div>
        <!-- SHOP LISTING-->
        <div class="col-lg-9 order-1 order-lg-2 mb-5 mb-lg-0">
          <div class="row mb-3 justify-content-between align-items-center">
            <?php
              $start = ($num_pro == 0) ? 0 : (($page - 1) * 6) + 1;
              $end = min($page * 6, $num_pro);
            ?>

            <p class="text-small text-muted mb-0">
              Showing <?= $start ?>–<?= $end ?> of <?= $num_pro ?> results
            </p>
            <div class="col-lg-6">
              <ul class="list-inline d-flex align-items-center justify-content-lg-end mb-0">
                
                <li class="list-inline-item">
                  <form method="GET">

                    <?php foreach($_GET as $key => $value){ 
                      if($key != "sorting" && $key != "page"){ ?>
                        <input type="hidden" name="<?= $key ?>" value="<?= $value ?>">
                    <?php } } ?>

                    <select class="selectpicker ml-auto" name="sorting"
                      onchange="this.form.submit()"
                      data-width="200"
                      data-style="bs-select-form-control">

                      <option value="default" <?= ($sorting == "default") ? "selected" : "" ?>>
                        Default sorting
                      </option>

                      <option value="popularity" <?= ($sorting == "popularity") ? "selected" : "" ?>>
                        Popularity
                      </option>

                      <option value="low-high" <?= ($sorting == "low-high") ? "selected" : "" ?>>
                        Price: Low to High
                      </option>

                      <option value="high-low" <?= ($sorting == "high-low") ? "selected" : "" ?>>
                        Price: High to Low
                      </option>

                    </select>

                  </form>
                </li>
              </ul>
            </div>
          </div>
          <div class="row">

            <?php 

              

            


            if ($num_pro == 0) {
                  echo "<p class='text-center'>No products found</p>";
                  return;
              }
            
            while ($row = $result->fetch_assoc())


              
            {
              ?>
            <!-- PRODUCT-->
            <div class="col-lg-4 col-sm-6">
              <div class="product text-center">
                <div class="position-relative mb-3">
                  <div class="badge text-white badge-"></div><a class="d-block" href="detail.php?id=<?= $row["id"] ?>"><img
                      class="img-fluid w-100" src="admins/product_image/<?php 
                      
                      $imgs = json_decode($row["img"], true);
                      echo $imgs[0];
                      
                      ?>" style="width:100%; height:250px;" alt="..."></a>
                  <div class="product-overlay">
                    <ul class="mb-0 list-inline">
                      <li class="list-inline-item m-0 p-0"><a class="btn btn-sm btn-outline-dark" href="#"><i
                            class="far fa-heart"></i></a></li>
                      <li class="list-inline-item m-0 p-0">
                        <a class="btn btn-sm btn-dark"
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
          <!-- PAGINATION-->
          <nav>
          <ul class="pagination justify-content-center justify-content-lg-end">

            <!-- Previous -->
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
              <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                «
              </a>
            </li>

            <?php for ($i = 1; $i <= $num_page; $i++) { ?>
              <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                  <?= $i ?>
                </a>
              </li>
            <?php } ?>

            <!-- Next -->
            <li class="page-item <?= ($page >= $num_page) ? 'disabled' : '' ?>">
              <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                »
              </a>
            </li>

          </ul>
        </nav>
        </div>
      </div>
    </div>
  </section>
</div>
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
<!-- Nouislider Config-->
<script>
  var range = document.getElementById('range');
  noUiSlider.create(range, {
    range: {
      'min': 0,
      'max': 2000
    },
    step: 5,
    start: [100, 1000],
    margin: 300,
    connect: true,
    direction: 'ltr',
    orientation: 'horizontal',
    behaviour: 'tap-drag',
    tooltips: true,
    format: {
      to: function (value) {
        return '$' + value;
      },
      from: function (value) {
        return value.replace('', '');
      }
    }
  });

</script>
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
  injectSvgSprite('https://bootstraptemple.com/files/icons/orion-svg-sprite.svg');

</script>
<!-- FontAwesome CSS - loading as last, so it doesn't block rendering-->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css"
  integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
</div>
</body>

</html>