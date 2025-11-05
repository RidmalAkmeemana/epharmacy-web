<?php
include '../config.php';

  //To get All Reqeust Headers 
  $headers = apache_request_headers();

  if ($api_key ==  $headers ["x-api-key"]){

   
    $searchText = $_POST['searchText'];
    $cat_id = $_POST['cat_id'];

    $sql ="SELECT *,product.img as 'product_imag' FROM `product` 
    INNER join category on product.catID = category.catID
    WHERE 
    product.name LIKE '%$searchText%'
    AND product.catID = '$cat_id'";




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
            "prodID"=> $row["prodID"],
            "name"=> $row["name"],
            "price"=> $row["price"] ,
            "description"=> $row["description"],
            "cat_name"=> $row["catName"] ,
            "product_image"=> $row["product_imag"]               


            ));
       
        }

   }else{
    $status = "false";
    $message = "No Results Found !";
   }


     //Response JOSN 
     echo json_encode(
        array(
            "products"=>$results, 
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