<!DOCTYPE html>
<html lang="en">

    
<head>
    <title>Osaka | home</title>
    <!-- LINKS BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- ICONES -->
    <link rel="stylesheet" href="bootstrap.css" />
	<link rel="stylesheet" href="style2.css"/>

    <link rel="icon" href="resource/logo.jpeg" />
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




    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <script src="script.js"></script>


</html>