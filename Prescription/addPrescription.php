<?php

include '../config.php';

  //To get All Reqeust Headers 
  $headers = apache_request_headers();

if ($api_key ==  $headers ["x-api-key"]){
   
    $id =  rand();

    $encodedImage = $_POST['image'];
	$emailText =$_POST['emailText'];
	$imageLocation = "../Images/Prescription/$id.jpg";
	$imagpath="Images/Prescription/$id.jpg";
    
	$uploade_url= $base_url.$imagpath;


    //echo $imagpath;

    $status = "";
    $message = "";
  

    if(file_put_contents($imageLocation, base64_decode($encodedImage))){

      

        //Update database

        $sql = "INSERT INTO `prescription` (`presID`, `img`, `email`, `price`, `note`, `orderStatus`, `date`) 
        VALUES (NULL, '$uploade_url', '$emailText', '', '', 'Pending', CURRENT_DATE);;"; 
    
        //echo  $sql;
    
            $status = "";
            $message = "";
    
    
            if(mysqli_query($conn, $sql)){
                    $status = "true";
                    $message =  "Prescription Update Success !";




            }else{
    
                    $status = "false";
                    $message = "Prescription Update Failed !";
            }
    
    


    }else{

        $status = "false";
        $message = "Prescription updload failed !";

    }

   //Response JOSN 
    echo json_encode(
        array(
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

