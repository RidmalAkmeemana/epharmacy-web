<?php
  include '../config.php';

  //To get All Reqeust Headers 
 $headers = apache_request_headers();

 if ($api_key ==  $headers ["x-api-key"]){


    $emailText = $_POST['emailText'];
    $price = $_POST['price'];
    $productID = $_POST['productID'];


     //Quary Call
     $sql = "INSERT INTO `product_order` (`OrderID`, `orderDate`, `price`, `orderStatus`,`email`,`pID`) VALUES (NULL, CURRENT_DATE, '$price','Pending','$emailText','$productID');"; 

    // echo  $sql;
    
     $status = "";
     $message = "";
     $orderID = "";
     
     if(mysqli_query($conn, $sql)){
       
        $orderID  = $conn->insert_id;
        $status = "true";
        $message = "Order Succes ! Thank you for your order!";
                   
        


     }else{

        $status = "false";
        $message = "Order Failed ! Try agin !";
     }



  //Response JOSN 
  echo json_encode(
    array(
       // "orderID"=>$orderID, 
        "status"=>$status,
        "message"=>$message
        )   
);

 }else{
 //Response JOSN 
    echo json_encode(
        array(
            "status"=>'405',
            "message"=>'Api key required !'
        )
        );
 }
 
 
 ?>