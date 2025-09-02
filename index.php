<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Facebook LogIn Form</title>
	<link rel="stylesheet" href="css/style.css">
</head>
<body>

	<div class="main-container">
		<div class="left-section">
			<h1 class="logo">Facebook</h1>
			<p class="description">
				Facebook helps you connect and share with the people in your life.
			</p>
		</div>

		<div class="right-section">
			<div class="form-container">
				<form action="login.php" method="POST" class="login-form">
					<input type="text" name="email" placeholder="Email or Phone Number">
					<input type="password" name="password" placeholder="Password">

					<button type="submit" class="login-btn">Log In</button>
					<a href="#" class="forgot-password">Forgotten Password?</a>
					<hr class="divider">
					<button class="create-account-btn">Create New Account</button>
				</form>
			</div>
		</div>
	</div>
	

	<script src="js/script.js"></script>
</body>
</html>