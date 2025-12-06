<?php

include "connection.php";

?>

<html lang="pt-br" data-bs-theme="dark">

<head>
    <title>Osaka | Apple</title>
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
                        <button class="btn btn-outline-primary" type="submit" onclick="basicSearch(0);">Search</button>
                    </form>
                    <a href="" class="a">Advanced</a>
                    <div class="btn-group m-3">
                        <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            category
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="apple.php">Apple</a></li>
                            <li><a class="dropdown-item" href="oppo.php">oppo</a></li>
                            <li><a class="dropdown-item" href="samsung.php">Samsung</a></li>
                            <li><a class="dropdown-item" href="asus.php">ASUS</a></li>
                            <li><a class="dropdown-item" href="nokia.php">Nokia</a></li>
                            <li><a class="dropdown-item" href="vivo.php">Vivo</a></li>

                        </ul>
                    </div>
                    <div class="btn-group m-3">
                        <button type="button" class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            View All
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">My profile</a></li>
                            <li><a class="dropdown-item" href="#">My Selling</a></li>
                            <li><a class="dropdown-item" href="#">My Product</a></li>
                            <li><a class="dropdown-item" href="#">Watchlist</a></li>
                            <li><a class="dropdown-item" href="#">Purchase History</a></li>
                            <li><a class="dropdown-item" href="#">Message</a></li>
                            <li><a class="dropdown-item" href="#">Contact Admin</a></li>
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





    <!-- Section CARDS -->
    <section class="py-8 py-md-11 ">
        <div class="container-fluid">
            <div class="row">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Apple</li>
                    </ol>
                </nav>
                <div class="col-2 m-2">
                    <ul class="list-group">
                        <li class="list-group-item">Mobile Phone & Tablet</li>
                        <li class="list-group-item">Cable</li>
                        <li class="list-group-item">earphones</li>
                        <li class="list-group-item">charges</li>
                        <li class="list-group-item">self stickers</li>
                        <li class="list-group-item">Power banks</li>
                        <li class="list-group-item">cases</li>
                        <li class="list-group-item">batteries</li>
                        <li class="list-group-item">charging connector</li>
                        <li class="list-group-item">Bluetooth Speaker</li>
                    </ul>

                </div>


                <!-- card -->

                <div class="col-8">

                    <div class="col-12">
                        <div class="container">
                            <p class="m">Mobile Phone & Tablet</p>

                            <div class="c">
                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="resource/AM.png" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">iPhone 13</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview1.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                               
                                            </div>


                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="resource/mobile/AM2.png" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="resource/mobile/AM3.png" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="container">
                            <p class="m">Cabel</p>

                            <div class="c">
                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="resource/image/ca.jpeg" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="resource/image/cabel.jpeg" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="resource/image/Cable.jpg" class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="container">
                            <p class="m">Earphones</p>

                            <div class="c">
                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="container">
                            <p class="m">charges</p>

                            <div class="c">
                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12">
                        <div class="container">
                            <p class="m">cases</p>

                            <div class="c">
                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-12">
                        <div class="container">
                            <p class="m">Bluetooth Speaker</p>

                            <div class="c">
                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card" style="width: 18rem;">
                                        <img src="..." class="card-img-top" alt="...">
                                        <div class="card-body">
                                            <h5 class="card-title">Card title</h5>
                                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                                <a href="singleProductview.php" type="button" class="btn btn-info">By now</a>
                                                <a href="cart.php" type="button" class="btn btn-warning">Add to cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>

                <!--  -->


                <?php include "footer.php"; ?>




                <!-- BOOTSTRAP JS -->
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

                <script src="script.js"></script>

</html>