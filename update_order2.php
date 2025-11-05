<?php
	require_once 'conn.php';
	
	if(ISSET($_POST['update'])){
		$o_id = $_POST['id'];
		$o_status = $_POST['status'];
		$o_price = $_POST['price'];

			mysqli_query($conn, "UPDATE `product_order` SET `price` = '$o_price', `orderStatus` = '$o_status' WHERE `OrderID` = '$o_id'") or die(mysqli_error());
  			header('location: n_orders.php');

$conn->close();
		
		
	}
?>