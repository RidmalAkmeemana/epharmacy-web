<?php
include '../config.php';

  //To get All Reqeust Headers 
  $headers = apache_request_headers();

  if ($api_key ==  $headers ["x-api-key"]){

   
    $searchText = $_POST['searchText'];


    $sql ="SELECT * FROM `category` WHERE `catName`LIKE '%$searchText%' ";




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

            "catID"=> $row["catID"],
            "catName"=> $row["catName"] ,
            "img"=> $row["img"]             
            
            ));
       
        }

   }else{

    $status = "false";
    $message = "No Results Found !";

   }


     //Response JOSN 
     echo json_encode(
        array(
            "categories"=>$results, 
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