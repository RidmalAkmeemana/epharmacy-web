<?php
  include '../config.php';

  //To get All Reqeust Headers 
 $headers = apache_request_headers();

 if ($api_key ==  $headers ["x-api-key"]){




    $results = array();

//Quary Call
$sql = "SELECT * FROM `lab_test`  ;";

$result = $conn->query($sql);


if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {

        $status = "true";
        $message ="Lab Test Loading Success !";
        array_push($results, array(

            "testID"=> $row["testID"],
            "name"=> $row["name"],
            "description"=> $row["description"],
            "price"=> $row["price"],

            ));

    }
}else {
        
    $status = "false";
    $message = "Lab Test Loading Failed ";
       
}



     //Response JOSN 
     echo json_encode(
        array(
            "labtests"=>$results, 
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