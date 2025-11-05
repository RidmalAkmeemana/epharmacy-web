<?php
// connect to the database
$conn = mysqli_connect('localhost', 'root', '', 'epharmacy');

// Uploads files
if (isset($_POST['save'])) { // if save button on the form is clicked
    // name of the uploaded file

        $proid = $_POST['pro_id'];
        $proname = $_POST['pro_name'];
        $prodescription = $_POST['pro_description'];
        $proprice = $_POST['pro_price'];
        $procat = $_POST['pro_category'];

        $filename = $_FILES['pro_image']['name'];

    // destination of the file on the server
     $destination = 'Images/Products/' . $filename;

    // get the file extension
    $extension = pathinfo($filename, PATHINFO_EXTENSION);

    // the physical file on a temporary uploads directory on the server
    $file = $_FILES['pro_image']['tmp_name'];
    $size = $_FILES['pro_image']['size'];

    if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
        echo "You file extension must be .jpg, .jpeg or .png";
    } elseif ($_FILES['pro_image']['size'] > 5000000) { // file shouldn't be larger than 5Megabyte(5Mb)
        echo "File too large!";
    } else {
        // move the uploaded (temporary) file to the specified destination
        if (move_uploaded_file($file, $destination)) 
        {
            $sql = "UPDATE `product` SET `name` = '$proname', `description` = '$prodescription', `price` = '$proprice', `img` = 'http://192.168.1.82/epharmacy/Images/Products/$filename', `catID` = '$procat' WHERE `prodID` = '$proid'";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("Update Successfully!");
                        window.location = "products.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("Update Failed");
                        window.location = "products.php";
                     </script>
                    ';;
            }
        } 
        else 
        {
            echo "Failed to upload file.";
        }
    }
}