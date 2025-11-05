<?php
	require_once 'conn.php';
	
	if(ISSET($_POST['update'])){
		$o_id = $_POST['id'];
		$o_status = $_POST['status'];
		$o_price = $_POST['price'];
		$o_note = $_POST['note'];

			mysqli_query($conn, "UPDATE `prescription` SET `price` = '$o_price', `note` = '$o_note', `orderStatus` = '$o_status' WHERE `presID` = '$o_id'") or die(mysqli_error());
  			header('location: p_orders.php');

$conn->close();
		
		
	}
?>