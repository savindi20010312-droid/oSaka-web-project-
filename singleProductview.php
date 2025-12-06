
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Osaka | home</title>
  <!-- LINKS BOOTSTRAP -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

  <!-- ICONES -->
  <link rel="stylesheet" href="bootstrap.css" />
  <link rel="stylesheet" href="style2.css" />

  <link rel="icon" href="resource/logo2.jpeg" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>
  <!-- nav bar -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary p-4">
    <div class="container">
      <!-- o usuário escolher o modo dark ou light -->

      <button class="btn btn-secondary me-4" id="alterarTemaSite" onclick="alterarTemaSite()"><i class="bi bi-brightness-high-fill"></i>
      </button>


      <!-- Logo -->
      <h1 class="h1">Osaka</h1>

      <!-- MENU -->
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">


          <form class="d-flex mt-3 fc" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-primary" type="submit">Search</button>
          </form>
          <a href="" class="a">Advanced</a>
          <div class="btn-group m-3">
            <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
              category
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Action</a></li>
              <li><a class="dropdown-item" href="#">Another action</a></li>
              <li><a class="dropdown-item" href="#">Something else here</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="#">Separated link</a></li>
            </ul>
          </div>
          <div class="btn-group m-3">
            <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
              View All
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Action</a></li>
              <li><a class="dropdown-item" href="#">Another action</a></li>
              <li><a class="dropdown-item" href="#">Something else here</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="#">Separated link</a></li>
            </ul>
          </div>
        </ul>

        <div class="d-flex">
          <a href="cart.php" class="bi bi-cart-check-fill mt-3" data-bs-toggle="modal" data-bs-target="#exampleModal"></a>
          <a href="index.php" class="btn btn-primary m-3" data-bs-toggle="modal" data-bs-target="#exampleModal">Logout</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- content -->
  <div class="col-12">
    <div class="container-fluid">
      <div class="d-flex flex-row">

        <div class="card" style="width: 18rem;">
          <img src="resource/AM.png" class="card-img-top" alt="...">
          
        </div>
        <div class="spvc">
          <a href="home.php" class="spvc1">Home </a> &nbsp; /
          <a href="singleProductview.php" class="dd1">Single Product View</a>
    
          <p class="spvc3">The iPhone 14 Pro and Pro Max feature a new Super Retina XDR display with updated ProMotion technology that allows for an Always-On display, a first for an iPhone. The Always-On display is made possible through a new 1Hz to 120Hz refresh rate along with improved power efficient technologies</p>
          <h5 class="spvc4">Colour : Black</h5>
          <h5 class="spvc4">Brand : Apple iPhone</h5>
          <h5 class="spvc4">Stock : In a stock</h5>
          <h5 class="spvc5">Price : Rs.30000.00</h5>
          <div class="d-flex flex-row ">
           
            <button class="cartb1" type="submit" id="payhere-payment" onclick="payNow(<?php echo $pid; ?>);">Buy Now</button>
            <a href="cart.php" class="cartb2">Add to cart</a>
          </div>



        </div>

      </div>

      <div class="mi">
        <div class="card" style="width: 18rem;">
          <img src="resource/AM.png" class="card-img-top" alt="...">
          <div class="card-body">
            <span class="badge rounded-pill text-bg-info">New</span><br />
            <p class="card-text">Apple iPhone 14 Pro Max</p>
            <p class="card-price">Rs.30000.00</p>
            <span class="card-text text-warning fw-bold">In Stock</span> <br />
            <button class="cb1">Add to cart</button>
            <button class="cb2">Buy Now</button>
          </div>

        </div>

        <div class="card" style="width: 18rem;">
          <img src="resource/AM.png" class="card-img-top" alt="...">
          <div class="card-body">
            <span class="badge rounded-pill text-bg-info">New</span><br />
            <p class="card-text">Apple iPhone 13 Pro Max</p>
            <p class="card-price">Rs.232,250</p>
            <span class="card-text text-warning fw-bold">In Stock</span> <br />
            <button class="cb1">Add to cart</button>
            <button class="cb2">Buy Now</button>
          </div>

        </div>
        <div class="card" style="width: 18rem;">
          <img src="resource/AM.png" class="card-img-top" alt="...">
          <div class="card-body">
            <span class="badge rounded-pill text-bg-info">New</span><br />
            <p class="card-text">Apple iPhone 15 Pro Max</p>
            <p class="card-price">Rs.699,999</p>
            <span class="card-text text-warning fw-bold">In Stock</span> <br />
            <button class="cb1">Add to cart</button>
            <button class="cb2">Buy Now</button>
          </div>

        </div>
        <div class="card" style="width: 18rem;">
          <img src="resource/AM.png" class="card-img-top" alt="...">
          <div class="card-body">
            <span class="badge rounded-pill text-bg-info">New</span><br />
            <p class="card-text">Apple iPhone 12 ZP/A</p>
            <p class="card-price">Rs. 210,920</p>
            <span class="card-text text-warning fw-bold">In Stock</span> <br />
            <button class="cb1">Add to cart</button>
            <button class="cb2">Buy Now</button>
          </div>

        </div>
        <div class="card" style="width: 18rem;">
          <img src="resource/AM.png" class="card-img-top" alt="...">
          <div class="card-body">
            <span class="badge rounded-pill text-bg-info">New</span><br />
            <p class="card-text">Apple iPhone 14 Pro Max</p>
            <p class="card-price">Rs. 421,990</p>
            <span class="card-text text-warning fw-bold">In Stock</span> <br />
            <button class="cb1">Add to cart</button>
            <button class="cb2">Buy Now</button>
          </div>

        </div>


      </div>
    </div>

  </div>




  <!-- content -->




  <?php include "footer.php"; ?>


  <!-- BOOTSTRAP JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

  <script src="script.js"></script>
</body>
</html>

