<?php
$servername = "localhost";
$username = "root";
$password ="";
$dbname = "epharmacy";


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 


//x-api-key for secure the URL 
$api_key = 4566;

//BASE URL
$base_url="http://192.168.1.82/epharmacy/";


// common header for all path 
header("Content-Type: application/json; charset=UTF-8");






?>