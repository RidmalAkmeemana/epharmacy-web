<?php
	require_once 'conn.php';
	
	if(ISSET($_POST['update'])){
		$o_id = $_POST['id'];
		$o_status = $_POST['status'];

			mysqli_query($conn, "UPDATE `lab_test_order` SET `orderStatus` = '$o_status' WHERE `orderID` = '$o_id'") or die(mysqli_error());
  			header('location: req_test.php');

$conn->close();
		
		
	}
?>