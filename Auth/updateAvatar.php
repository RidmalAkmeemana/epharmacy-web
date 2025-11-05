<?php

include '../config.php';

  //To get All Reqeust Headers 
  $headers = apache_request_headers();

if ($api_key ==  $headers ["x-api-key"]){


    $encodedImage = $_POST['image'];
	$emailText =$_POST['emailText'];
	$imageLocation = "../Images/User/$emailText.jpg";
	$imagpath="Images/User/$emailText.jpg";
    
	$uploade_url= $base_url.$imagpath;


    //echo $imagpath;

    $status = "";
    $message = "";
    $results = array();

    if(file_put_contents($imageLocation, base64_decode($encodedImage))){

      

        //Update database

        $sql = "UPDATE `customer` 
        SET  `image`='$uploade_url'
        WHERE `email` ='$emailText';"; 
    
        //echo  $sql;
    
            $status = "";
            $message = "";
    
    
            if(mysqli_query($conn, $sql)){
                    $status = "true";
                    $message = "User Profile Update Success !";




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
    
    


    }else{

        $status = "false";
        $message = "User avatar updload failed !";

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

