<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

	$email = $_POST["email"];
	$password = $_POST["password"];

	$correct_email = "text@example.com";
	$correct_password = "password123";

	if (empty($email) || empty($password)) {
		echo "Please enter both email and passowrd!";


	} elseif ($email !== $correct_email) {
		echo "Incorrect email! Please try again.";

	} elseif ($password !== $correct_password) {
		echo "Incorrect passowrd! Please try again.";

	} else {
		echo "Login successful! Welcome to Facebook.";
	}	

	} else {
		header("Location: index.php");
		exit();
	
}
?>