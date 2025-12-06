<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="style.css" />
	<title>Sign in & Sign up Form</title>
	<link rel="stylesheet" href="bootstrap.css" />
	<link rel="stylesheet" href="style.css" />

	<link rel="icon" href="resource/logo2.jpeg" />
</head>

<body>
	<div class="container">
		<div class="forms-container">
			<div class="signin-signup">
				<form action="#" class="sign-in-form">
					<h2 class="title">Sign in</h2>
					<div class="col-12 d-none" id="msgdiv1">
						<div class="alert alert-danger" role="alert" id="msg1">

						</div>
					</div>

					<?php
					$e = "";
					$p = "";

					if (isset($_COOKIE["email"])) {
						$e = $_COOKIE["email"];
					}

					if (isset($_COOKIE["password"])) {
						$p = $_COOKIE["password"];
					}
					?>
					<div class="input-field">
						<i class="fas fa-user"></i>
						<input type="text" placeholder="Email" id="e2" value="<?php echo $e; ?>" />
					</div>
					<div class="input-field">
						<i class="fas fa-lock"></i>
						<input type="password" placeholder="Password" id="p2" value="<?php echo $p; ?>" />
					</div>
					<div class="col-6">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" id="rememberme" />
							<label class="form-check-label">Remember Me</label>
						</div>
					</div>
					<div class="col-6 text-end">
						<a href="#" class="link-primary" onclick="forgotPassword();">Forgot Password?</a>
					</div>

					<div class="col-12 col-lg-6 d-grid">
						<button class="btn btn-primary" onclick="signin();">Sign In</button>
					</div>


					<div class="col-12 col-lg-6 d-grid">
						<a href="adminLogin.php" class="btn btn-success">Admin Login</a>
					</div>

					<p class="social-text">Or Sign in with social platforms</p>
					<div class="social-media">
						<a href="#" class="social-icon">
							<i class="fab fa-facebook-f"></i>
						</a>
						<a href="#" class="social-icon">
							<i class="fab fa-twitter"></i>
						</a>
						<a href="#" class="social-icon">
							<i class="fab fa-google"></i>
						</a>
						<a href="#" class="social-icon">
							<i class="fab fa-linkedin-in"></i>
						</a>
					</div>
				</form>


				<form action="#" class="sign-up-form">
					<h2 class="title">Sign up</h2>
					<div class="col-12 d-none" id="msgdiv">
						<div class="alert alert-danger" role="alert" id="msg">

						</div>
					</div>

					<div class="col-6 input-field">
						<i class="fas fa-user"></i>
						<input type="text" placeholder="Username" id="u" />
					</div>

					<div class="col-12 input-field">
						<i class="fas fa-envelope"></i>
						<input type="email" placeholder="Email" id="e" />
					</div>
					<div class="input-field">
						<i class="fas fa-lock"></i>
						<input type="password" placeholder="Password" id="p" />
					</div>
					<div class="input-field">
						<i class="fas fa-phone"></i>
						<input type="mobile" placeholder="Mobile" id="mobile" />
					</div>
					<div class="input-field">
						<i class="fas fa-users"></i>
						
						<select class="form-select" aria-label="Default select example" id="gender">
						<label class="form-label">Gender</label>	
						
							<option value="1">Male</option>
							<option value="2">female</option>

						</select>
					</div>
					<input type="submit" class="btn" value="Sign up" onclick="signup();" />
					<p class="social-text">Or Sign up with social platforms</p>
					<div class="social-media">
						<a href="#" class="social-icon">
							<i class="fab fa-facebook-f"></i>
						</a>
						<a href="#" class="social-icon">
							<i class="fab fa-twitter"></i>
						</a>
						<a href="#" class="social-icon">
							<i class="fab fa-google"></i>
						</a>
						<a href="#" class="social-icon">
							<i class="fab fa-linkedin-in"></i>
						</a>
					</div>
				</form>
			</div>
		</div>

		<div class="panels-container">
			<div class="panel left-panel">
				<div class="content">
					<div class="col-12 logo"></div>
					<br />
					<h3>oSaka</h3>
					<p>
						Best efforts for your dream phone
					</p>
					<button class="btn transparent" id="sign-up-btn">
						Sign up
					</button>
				</div>
				<img src="https://i.ibb.co/6HXL6q1/Privacy-policy-rafiki.png" class="image" alt="" />
			</div>
			<div class="panel right-panel">
				<div class="content">
					<div class="col-12 logo"></div>
					<br />
					<h3>oSaka</h3>
					<p>
						Thank you for being part of our community. Your presence enriches our
						shared experiences. Let's continue this journey together!
					</p>
					<button class="btn transparent" id="sign-in-btn">
						Sign in
					</button>
				</div>
				<img src="https://i.ibb.co/nP8H853/Mobile-login-rafiki.png" class="image" alt="" />
			</div>
		</div>
	</div>
	<!-- modal -->
	<div class="modal" tabindex="-1" id="fpmodal">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Forgot Password</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">

					<div class="row g-3">

						<div class="col-6">
							<label class="form-label">New Password</label>
							<div class="input-group mb-3">
								<input type="password" class="form-control" id="np" />
								<button id="npb" class="btn btn-outline-secondary" type="button" onclick="showPassword1();">Show</button>
							</div>
						</div>

						<div class="col-6">
							<label class="form-label">Re-type Password</label>
							<div class="input-group mb-3">
								<input type="password" class="form-control" id="rnp" />
								<button id="rnpb" class="btn btn-outline-secondary" type="button" onclick="showPassword2();">Show</button>
							</div>
						</div>

						<div class="col-12">
							<label class="form-label">Verification Code</label>
							<input type="text" class="form-control" id="vcode" />
						</div>

					</div>

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
					<button type="button" class="btn btn-primary" onclick="resetPassword();">Reset</button>
				</div>
			</div>
		</div>
	</div>
	<!-- modal -->



	<!-- footer -->
	<div class="col-12 fixed-bottom d-none d-lg-block">
		<p class="text-center">&copy; 2022 osaka.lk || All Rights Reserved</p>
	</div>
	<!-- footer -->

	<script src="script.js"></script>
	<script src="bootstrap.js"></script>
</body>

</html>