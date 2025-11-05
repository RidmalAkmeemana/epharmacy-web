<?php
  include '../config.php';

  //To get All Reqeust Headers 
 $headers = apache_request_headers();

 if ($api_key ==  $headers ["x-api-key"]){

    // $firstNameText = $_POST['firstNameText'];
    // $lastNameText = $_POST['lastNameText'];
    $emailText = $_POST['emailText'];
    $passwordText = $_POST['passwordText'];
    $encryptedPassword = md5($passwordText);

     //Quary Call
     $sql = "INSERT INTO `customer` (`email`, `pwd`, `fname`, `lname`, `address`, `phoneNo`, `image`) 
                        VALUES ('$emailText', '$encryptedPassword',NULL, NULL,NULL, NULL, NULL);"; 

    // echo  $sql;
    
     $status = "";
     $message = "";
     $results = array();

     if(mysqli_query($conn, $sql)){
       


                    //Quary Call
                    $sql = "SELECT * FROM `customer` WHERE `email`= '$emailText' AND `pwd`= '$encryptedPassword';";

                    $result = $conn->query($sql);


                 


                
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {

                            $status = "true";
                            $message = "User Register Sucess !";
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
                            $message = "User Register Failed ! Your Email address is already taken !";

                                
                            }

        


     }else{

        $status = "false";
        $message = "User Register Failed ! Your Email address is already taken !";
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