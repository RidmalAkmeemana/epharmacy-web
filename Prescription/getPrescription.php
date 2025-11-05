<?php
  include '../config.php';

  //To get All Reqeust Headers 
 $headers = apache_request_headers();

 if ($api_key ==  $headers ["x-api-key"]){

    $emailText = $_POST['emailText'];
    

    //Quary Call
    $sql = "SELECT * FROM `prescription` WHERE `email`= '$emailText';";

    //echo $sql;

    $result = $conn->query($sql);


    $status = "";
    $message = "";


    $results = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {

            $status = "true";
            $message = "Prescription get Success !";
            array_push($results, array(
                "orderId"=> $row["presID"],
                "price"=> $row["price"],
                "note"=> $row["note"],
                "email"=> $row["email"],
                "orderStatus"=> $row["orderStatus"],
                "date"=> $row["date"],              
                "presImg"=> $row["img"]     
                ));

        }
    }else {
            
        $status = "false";
        $message = "Prescription get Failed !!";
           
    }


    //Response JOSN 
    echo json_encode(
        array(
            "prescriptions"=>$results, 
            "status"=>$status,
            "message"=>$message
            )   
    );

 }
 else{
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