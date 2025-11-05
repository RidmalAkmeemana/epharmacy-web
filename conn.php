<?php
	$conn = mysqli_connect("localhost", "root", "", "epharmacy");
	
	if(!$conn){
		die("Error: Failed to connect to database!");
	}
	
	$default_query = mysqli_query($conn, "SELECT * FROM `admin`") or die(mysqli_error());
	$check_default = mysqli_num_rows($default_query);
	
	if($check_default === 0){
		$enrypted_password = md5('admin');
		mysqli_query($conn, "INSERT INTO `admin` VALUES('', 'Administrator', 'admin', '$enrypted_password', 'administrator')") or die(mysqli_error());
		return false;
	}
?>