<?php
  include '../config.php';

  //To get All Reqeust Headers 
 $headers = apache_request_headers();

 if ($api_key ==  $headers ["x-api-key"]){

    $emailText = $_POST['emailText'];
    $passwordText = $_POST['passwordText'];
    $encryptedPassword = md5($passwordText);


    //Quary Call
    $sql = "SELECT * FROM `customer` WHERE `email`= '$emailText' AND `pwd`= '$encryptedPassword';";

    $result = $conn->query($sql);


    $status = "";
    $message = "";


    $results = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {

            $status = "true";
            $message = "Authnitcation Sucesss !";
            array_push($results, array(

                "fname"=> $row["fname"],
                "lname"=> $row["lname"],
                "email"=> $row["email"],
                "full_name"=> $row["fname"].' '.$row["lname"],
                "address"=> $row["address"],
                "phoneNo"=> $row["phoneNo"],              
                "avtar_url"=> $row["image"],

                ));

        }
    }else {
            
        $status = "false";
        $message = "Authnitcation Failed ! Please Check Your User Name And Password !";
           
    }


    //Response JOSN 
    echo json_encode(
        array(
            "payload"=>$results, 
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