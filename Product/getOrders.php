<?php
include '../config.php';

  //To get All Reqeust Headers 
  $headers = apache_request_headers();

  if ($api_key ==  $headers ["x-api-key"]){

   
    $emailText = $_POST['emailText'];
    $order_date = $_POST['order_date'];

    $sql ="SELECT * FROM `product_order`
    INNER join  product on product_order.pID = product.prodID
    WHERE `email` = '$emailText' AND `orderDate` = '$order_date';";




    $status = "";
    $message = "";
    $results = array();


    $result = $conn->query($sql);

    $x = $result->num_rows;


    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $status = "true";
            $message = "Results Found !";
           array_push($results, array(
            "order_id"=> $row["OrderID"],
            "order_date"=> $row["orderDate"],
            "order_price"=> $row["price"],
            "orderStatus"=> $row["orderStatus"],
            "name"=> $row["name"],
            "price"=> $row["price"] ,
            "product_image"=> $row["img"]               


            ));
       
        }

   }else{
    $status = "false";
    $message = "No Results Found !";
   }


     //Response JOSN 
     echo json_encode(
        array(
            "orders_list"=>$results, 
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