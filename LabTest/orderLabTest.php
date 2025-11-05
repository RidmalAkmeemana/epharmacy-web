<?php
include '../config.php';

//To get All Reqeust Headers 
$headers = apache_request_headers();

if ($api_key ==  $headers["x-api-key"]) {

    $emailText = $_POST['emailText'];
    $orderDate = $_POST['orderDate'];
    $orderTime = $_POST['orderTime'];
    $price = $_POST['price'];
    $testID = $_POST['testID'];
    //Quary Call
    $sql = "INSERT INTO `lab_test_order` (`orderID`, `orderDate`, `time`, `orderStatus`, `testID`, `email`)
     VALUES (NULL, '$orderDate', '$orderTime', 'Pending', '$testID', '$emailText');";

    // echo  $sql; 
    $status = "";
    $message = "";


    if (mysqli_query($conn, $sql)) {
        $status = "true";
        $message = "Lab Test Order Success  !";
    } else {
        $status = "false";
        $message ="Lab Test Order Failed  !";
    }
    //Response JOSN 
    echo json_encode(
        array(
            "status" => $status,
            "message" => $message
        )
    );
} else {
    //Response JOSN 
    echo json_encode(
        array(
            "status" => '405',
            "message" => 'Api key required !'
        )
    );
}
