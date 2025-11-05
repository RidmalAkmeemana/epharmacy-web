<?php
  include '../config.php';

  //To get All Reqeust Headers 
 $headers = apache_request_headers();

 if ($api_key ==  $headers ["x-api-key"]){

	$emailText =$_POST['emailText'];

    $results = array();

//Quary Call
$sql = "SELECT * FROM `lab_test`
INNER Join lab_test_order on lab_test.testID = lab_test_order.testID
WHERE `email` = '$emailText';";

//echo $sql;
$result = $conn->query($sql);


if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {

        $status = "true";
        $message ="Lab Test Loading Success !";
        array_push($results, array(

            "testID"=> $row["testID"],
            "name"=> $row["name"],
            "description"=> $row["description"],
            "orderStatus"=> $row["orderStatus"],
            "price"=> $row["price"],
            "order_date"=> $row["orderDate"],
            "order_time"=> $row["time"],
            ));

    }
}else {
        
    $status = "false";
    $message = "Lab Test Loading Failed ";
       
}



     //Response JOSN 
     echo json_encode(
        array(
            "labtestOrders"=>$results, 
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
   
   
    mysqli_close($conn);
?>