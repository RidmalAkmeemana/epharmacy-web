<?php
// connect to the database
$conn = mysqli_connect('localhost', 'root', '', 'epharmacy');

// Uploads files
if (isset($_POST['save'])) { // if save button on the form is clicked
    // name of the uploaded file

        $plid = $_POST['pl_id'];
        $plname = $_POST['pl_name'];
        $pldes = $_POST['pl_description'];
        $plbr = $_POST['pl_breakfast'];
        $plabr = $_POST['pl_afbreakfast'];
        $plln = $_POST['pl_lunch'];
        $pldin = $_POST['pl_dinner'];
        $pladin = $_POST['pl_afdinner'];
        $auth = "Admin";

            $sql = "INSERT INTO diet_plan (planID,name, description, breakfast, afbreakfast, lunch, dinner, afdinner, email) VALUES ('$plid','$plname','$pldes','$plbr','$plabr','$plln','$pldin','$pladin','$auth')";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("File Upload Successfully!");
                        window.location = "diet.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("ID Already Taken");
                        window.location = "diet.php";
                     </script>
                    ';;
            }
}