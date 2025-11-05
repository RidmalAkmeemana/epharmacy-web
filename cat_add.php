<?php
// connect to the database
$conn = mysqli_connect('localhost', 'root', '', 'epharmacy');

// Uploads files
if (isset($_POST['save'])) { // if save button on the form is clicked
    // name of the uploaded file

        $catid = $_POST['cat_id'];
        $catname = $_POST['cat_name'];

        $filename = $_FILES['cat_image']['name'];

    // destination of the file on the server
    $destination = 'Images/Categories/' . $filename;

    // get the file extension
    $extension = pathinfo($filename, PATHINFO_EXTENSION);

    // the physical file on a temporary uploads directory on the server
    $file = $_FILES['cat_image']['tmp_name'];
    $size = $_FILES['cat_image']['size'];

    if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
        echo "You file extension must be .jpg, .jpeg or .png";
    } elseif ($_FILES['cat_image']['size'] > 5000000) { // file shouldn't be larger than 5Megabyte(5Mb)
        echo "File too large!";
    } else {
        // move the uploaded (temporary) file to the specified destination
        if (move_uploaded_file($file, $destination)) 
        {
            $sql = "INSERT INTO category (catID,catName, img) VALUES ('$catid','$catname','http://192.168.1.82/epharmacy/Images/Categories/$filename')";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("File Upload Successfully!");
                        window.location = "cat.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("Category ID Already Taken");
                        window.location = "cat.php";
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