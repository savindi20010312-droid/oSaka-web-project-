<html lang="pt-br" data-bs-theme="dark">

<head>
    <title>Osaka | home</title>
    <!-- LINKS BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- ICONES -->
    <link rel="stylesheet" href="bootstrap.css" />
	<link rel="stylesheet" href="style2.css"/>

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
                            <li><a class="dropdown-item" href="userProfile.php">My profile</a></li>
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



    <header class="container my-4">
        <div class="row">
            <!-- vai ocupar todo o espaço se a tela for pequena -->
            <!-- col-lg-6 para telas grandes -->


            <div class="col-12  my-4 img-thumbnail">
                <!-- <img src="img/passport.jpg" alt="Passaporte no mapa mundi p-5" class="img-fluid img-thumbnail"> -->
                <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">

                        <!--   Carousel Amazônia           -->
                        <div class="carousel-item active">
                            <img src="resource/slider images/apple-prodect.jpeg" class="d-block w-100" alt="vitória régiaa">
                        </div>
                        <!--    Fim    Amazônia      -->


                        <!--             Carousel Aurora Boreal -->
                        <div class="carousel-item">
                            <img src="resource/slider images/apple-prodect.jpeg" class="d-block w-100" alt="aurora boreal">
                        </div>
                        <!--       Fim Aurora        -->


                        <!-- Carousel Egito             -->
                        <div class="carousel-item">
                            <img src="resource/slider images/apple-prodect.jpeg" class="d-block w-100" alt="Egito">
                        </div>
                        <!--    Fim   Egito       -->




                    </div>
                    <!--        Fim de carousel-inner    -->
                </div>
            </div>


        </div>
    </header>

    <!-- Section CARDS -->
    <section class="py-8 py-md-11 ">
        <div class="container">
            <div class="row">
                <p class="p">Shop Popular Brands</p>

                <!--   Mundo Inteiro       -->
              
                        <div class="col-12 col-md-4 ">
                            <div class="card" style="width: 18rem;">
                                
                                <div class="card-body">
                                    <h5 class="card-title">Apple</h5>
                                    <img src="resource/img/Apple-Logo.jpeg" class="card-img-top" alt="...">
                                    <a href="apple.php" class="btn btn-primary">click</a>
                                </div>
                            </div>

                        </div>
                

                <!-- Experiência Personalizada -->
             
                        <div class="col-12 col-md-4 ">
                            <div class="card" style="width: 18rem;">
                                
                                <div class="card-body">
                                    <h5 class="card-title">oppo</h5>
                                    <img src="resource/img/download.jpeg" class="card-img-top" alt="...">
                                    <a href="oppo.php" class="btn btn-primary">click</a>
                                </div>
                            </div>

                        </div>
                  

                <!-- Atendimento 24h  -->
                <div class="col-12 col-md-4 ">
                    <div class="card" style="width: 18rem;">
                        
                        <div class="card-body">
                            <h5 class="card-title">Samsung</h5>
                            <img src="resource/img/samsung.jpeg" class="card-img-top" alt="...">
                            <a href="samsung.php" class="btn btn-primary">click</a>
                        </div>
                    </div>

                </div>

                <div class="col-12 col-md-4 mt-2">
                    <div class="card" style="width: 18rem;">
                        
                        <div class="card-body">
                            <h5 class="card-title">ASUS</h5>
                            <img src="resource/img/asus.jpeg" class="card-img-top" alt="...">
                            <a href="asus.php" class="btn btn-primary">click</a>
                        </div>
                    </div>

                </div>

                <div class="col-12 col-md-4 mt-2">
                    <div class="card" style="width: 18rem;">
                        <img src="resource/img/Nokia.jpeg" class="card-img-top" alt="...">
                        <div class="card-body">
                            
                        <h5 class="card-title">Nokia</h5>
                            <a href="nokia.php" class="btn btn-primary">click</a>
                        </div>
                    </div>

                </div>
                </br>
                <div class="col-12 col-md-4 mt-2">
                    <div class="card" style="width: 18rem;">
                       
                        <div class="card-body">
                            <h5 class="card-title">Vivo</h5>
                            <img src="resource/img/vivo.jpeg" class="card-img-top" alt="...">
                            <a href="vivo.php" class="btn btn-primary">click</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-- REDES SOCIAIS -->
    <section class=" mt-5 mt-5 pt-8 pb-4">
        <div class="container">
            <div class="row">
                <div class="offset-lg-2 col-lg-8 col-md-12 col-12">
                    <div class="text-center px-lg-18 mb-8">
                        <p class="text-sucess"><strong><i class="bi bi-airplane"></i></strong> oSaka <i class="bi bi-globe"></i></strong></p>
                        <p class="mb-0">
                        One thing, Three Stunning looks
                        </p>
                        <div class="mt-4">
                            <a href="0" class="text-inherit text-success me-3" target="_blank" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                            <a href="0" class="text-inherit text-success me-3" target="_blank" title="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="0" class="text-inherit text-success me-3" target="_blank" title="Facebook"><i class="bi bi-facebook"></i></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </section>

    <?php include "footer.php"; ?>


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <script src="script.js"></script>

</html>