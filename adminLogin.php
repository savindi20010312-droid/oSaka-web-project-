<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
    <title>Osaka | AdminLogin</title>
    <!-- LINKS BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- ICONES -->
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style2.css" />


    <link rel="icon" href="resource/logo2.jpeg" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Background and Form Styling */
        .login-background {
            background: linear-gradient(90deg, rgba(105, 0, 199, 1) 0%, rgba(0, 199, 149, 1) 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-form {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .login-form:hover {
            transform: scale(1.05);
        }

        /* Input and Button Styling */
        .form-control {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-control:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(105, 0, 199, 0.5);
        }

        .login-btn {
            width: 100%;
            background: rgba(255, 255, 255, 0.8);
            /* Simplified background */
            color: rgba(105, 0, 199, 1);
            /* Color matching the gradient */
            border: 2px solid rgba(105, 0, 199, 1);
            /* Border color matching the text */
            padding: 0.75rem 0;
            margin-top: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .login-btn:hover {
            background: rgba(105, 0, 199, 1);
            /* Gradient color on hover */
            color: white;
            /* White text on hover */
            border-color: transparent;
            /* Border disappears on hover */
        }

        /* Checkbox and Title Styling */
        .checkbox-label {
            user-select: none;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .checkbox-label input {
            margin-right: 0.5rem;
        }

        .login-title {
            color: rgba(255, 255, 255, 0.9);
            text-align: center;
            margin-bottom: 2rem;

            font-style: oblique;
        }
    </style>
</head>

<body>
    <div class="login-background">
        <div class="login-form shadow-lg">
            <img src="resource/logo2.jpeg" class="lo" width="100">
            <div class="login-title text-2xl mb-2">Welcome to AdminPanel !!</div>
            <input type="text" placeholder="Email" class="form-control" id="e"/>
            <!-- <input type="password" placeholder="Password" class="form-control" /> -->
            <label class="checkbox-label">
                <input type="checkbox" /> Remember Me
            </label>
            <div class="col-12 d-grid">
            <button class="btn btn-primary" onclick="adminVerification();">Send Verification Code</button>
            </div>
            <button class="login-btn">Login</button>
        </div>

        <div class="modal" tabindex="-1" id="verificationModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Admin Verification</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Enter Your Verification Code</label>
                            <input type="text" class="form-control" id="vcode">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="verify();">Verify</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 fixed-bottom text-center">
                <p>&copy; 2022 oSaka.lk | All Rights Reserved</p>
            </div>

    </div>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>