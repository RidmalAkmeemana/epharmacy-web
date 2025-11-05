<?php
  include '../config.php';

  //To get All Reqeust Headers 
 $headers = apache_request_headers();

   

 if ($api_key ==  $headers ["x-api-key"]){

    $firstNameText = $_POST['firstNameText'];
    $lastNameText = $_POST['lastNameText'];
    $emailText = $_POST['emailText']; //Required
    $addressText = $_POST['addressText'];
    $phoneNoText = $_POST['phoneNoText'];
    //Quary Call
    $sql = "UPDATE `customer` 
    SET  `fname`='$firstNameText',`lname`='$lastNameText',`address`='$addressText',`phoneNo`='$phoneNoText' 
    WHERE `email` ='$emailText';"; 

    //echo  $sql;

        $status = "";
        $message = "";
        $results = array();

        if(mysqli_query($conn, $sql)){
               

            //Update user
            //Quary Call
                $sql = "SELECT * FROM `customer` WHERE `email`= '$emailText'";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
            
                        $status = "true";
                        $message = "User Profile Update Success !";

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
                    $message = "User Payload loading Faild ";
                       
                }



        }else{
               
                $status = "false";
                $message = "User Profile Update Failed !";
        }



        //Response JOSN 
    echo json_encode(
        array(
            "payload"=>$results, 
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