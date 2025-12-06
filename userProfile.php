<!DOCTYPE html>
<html lang="en">

<head>
    <title>Osaka | home</title>
    <!-- LINKS BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- ICONES -->
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style2.css" />


    <link rel="icon" href="resource/logo.jpeg" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>

    <!-- header -->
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
                            <li><a class="dropdown-item" href="userProfile.php">userProfile</a></li>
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
    <div class="container rounded bg-white mt-5 mb-5">
        <div class="row">


            <div class="col-md-3 border-right">
                <div class="d-flex flex-column align-items-center text-center p-3 py-5"><img class="rounded-circle mt-5" width="150px" src="resource/profile_img/profile.jpeg"><span class="font-weight-bold">Savindi Liyanage</span><span class="text-black-50">savindiliyanage328190@mail.com.my</span><span> </span></div>
            </div>
            <div class="col-md-5 border-right">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-right">Profile Settings</h4>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12"><label class="labels">Name</label><input id="username" type="text" class="form-control" placeholder="Enter your name" value="<?php echo $user_details["username"]; ?>"></div>

                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12"><label class="labels">Mobile Number</label><input id="mobile" type="text" class="form-control" placeholder="enter phone number" value="<?php echo $user_details["mobile"]; ?>"></div>
                        <div class="col-12">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" value="<?php echo $user_details["password"]; ?>" readonly />
                                <span class="input-group-text bg-primary" id="basic-addon2">
                                    <i class="bi bi-eye-slash-fill text-white"></i>
                                </span>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input type="text" class="form-control" readonly value="<?php echo $user_details["email"]; ?>" />
                        </div>

                        <div class="col-12">
                            <label class="form-label">Registered Date</label>
                            <input type="text" class="form-control" readonly value="<?php echo $user_details["joined_date"]; ?>" />
                        </div>

                        <div class="col-12">
                            <label class="form-label">Address Line 01</label>

                            <?php
                            if (empty($address_details["line1"])) {
                            ?>
                                <input id="line1" type="text" class="form-control" />
                            <?php
                            } else {
                            ?>
                                <input id="line1" type="text" class="form-control" value="<?php echo $address_details["line1"]; ?>" />
                            <?php
                            }
                            ?>

                        </div>

                        <div class="col-12">
                            <label class="form-label">Address Line 02</label>
                            <?php
                            if (empty($address_details["line2"])) {
                            ?>
                                <input id="line2" type="text" class="form-control" />
                            <?php
                            } else {
                            ?>
                                <input id="line2" type="text" class="form-control" value="<?php echo $address_details["line2"]; ?>" />
                            <?php
                            }
                            ?>
                        </div>



                        <div class="col-6">
                            <label class="form-label">Province</label>
                            <select class="form-select" id="province">
                                <option value="0">Select Province</option>
                                <?php
                                for ($x = 0; $x < $province_rs->num_rows; $x++) {
                                    $province_data = $province_rs->fetch_assoc();
                                ?>
                                    <option value="<?php echo $province_data["province_id"]; ?>" <?php
                                                                                                    if (!empty($address_details["province_id"])) {
                                                                                                        if ($province_data["province_id"] == $address_details["province_id"]) {
                                                                                                    ?>selected<?php
                                                                                                        }
                                                                                                    }
                                                                                            ?>>
                                        <?php echo $province_data["province_name"]; ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>


                        <div class="col-6">
                            <label class="form-label">District</label>
                            <select class="form-select" id="distict">
                                <option value="0">Select District</option>
                                <?php
                                for ($x = 0; $x < $district_rs->num_rows; $x++) {
                                    $district_data = $district_rs->fetch_assoc();
                                ?>
                                    <option value="<?php echo $district_data["distict_ID"]; ?>" <?php
                                                                                                if (!empty($address_details["distict_ID"])) {
                                                                                                    if ($district_data["distict_ID"] == $address_details["distict_ID"]) {
                                                                                                ?>selected<?php
                                                                                                    }
                                                                                                }
                                                                                            ?>>
                                        <?php echo $district_data["distict_name"]; ?>
                                    </option>
                                <?php
                                }
                                ?>

                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">City</label>
                            <select class="form-select" id="city">
                                <option value="0">Select City</option>
                                <?php
                                for ($x = 0; $x < $city_rs->num_rows; $x++) {
                                    $city_data = $city_rs->fetch_assoc();
                                ?>
                                    <option value="<?php echo $city_data["city_id"]; ?>" <?php
                                                                                            if (!empty($address_details["city_id"])) {
                                                                                                if ($city_data["city_id"] == $address_details["city_id"]) {
                                                                                            ?>selected<?php
                                                                                                }
                                                                                            }
                                                                                            ?>>
                                        <?php echo $city_data["city_name"]; ?>
                                    </option>
                                <?php
                                }
                                ?>

                            </select>
                        </div>

                        <div class="col-6">
                            <label class="form-label">Postal Code</label>
                            <?php
                            if (empty($address_details["postal_code"])) {
                            ?>
                                <input id="pcode" type="text" class="form-control" />
                            <?php
                            } else {
                            ?>
                                <input id="pcode" type="text" class="form-control" value="<?php echo $address_details["postal_code"]; ?>" />
                            <?php
                            }
                            ?>

                        </div>
                        <div class="col-12">
                            <label class="form-label">Gender</label>
                            <input type="text" class="form-control" value="<?php echo $user_details["gender_name"]; ?>" readonly />
                        </div>
                        <div class="col-md-12"><label class="labels">Education</label><input type="text" class="form-control" placeholder="education" value=""></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6"><label class="labels">Country</label><input type="text" class="form-control" placeholder="country" value=""></div>
                        <div class="col-md-6"><label class="labels">State/Region</label><input type="text" class="form-control" value="" placeholder="state"></div>
                    </div>
                    <div class="mt-5 text-center"><button class="btn btn-primary profile-button" type="button" onclick="updateProfile();">Save Profile</button></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 py-5">
                    <div class="d-flex justify-content-between align-items-center experience"><span>Edit Experience</span><span class="border px-3 p-1 add-experience"><i class="fa fa-plus"></i>&nbsp;Experience</span></div><br>
                    <div class="col-md-12"><label class="labels">Experience in Designing</label><input type="text" class="form-control" placeholder="experience" value=""></div> <br>
                    <div class="col-md-12"><label class="labels">Additional Details</label><input type="text" class="form-control" placeholder="additional details" value=""></div>
                </div>
            </div>



        </div>
    </div>
    </div>
    </div>





    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <script src="script.js"></script>
</body>

</html>
