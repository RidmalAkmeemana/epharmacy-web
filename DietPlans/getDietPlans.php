<?php
  include '../config.php';

  //To get All Reqeust Headers 
 $headers = apache_request_headers();

 if ($api_key ==  $headers ["x-api-key"]){

 
    $emailText =$_POST['emailText'];

    //Quary Call
    $sql = "SELECT * FROM `diet_plan`;";

    $result = $conn->query($sql);


    $status = "";
    $message = "";


    $results = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {

            $status = "true";
            $message = "Diet Plans get Success !";
            array_push($results, array(

                "name"=> $row["name"],
                "description"=> $row["description"],
                "email"=> $row["email"],
                "breakfast"=> $row["breakfast"],
                "afbreakfast"=> $row["afbreakfast"],              
                "lunch"=> $row["lunch"],  
                "dinner"=> $row["dinner"],  
                "afdinner"=> $row["afdinner"],        
                ));

        }
    }else {
            
        $status = "false";
        $message = "Diet Plans get Failed !stil not added for you ";
           
    }


    //Response JOSN 
    echo json_encode(
        array(
            "diet_plans"=>$results, 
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