<?php
// connect to the database
$conn = mysqli_connect('localhost', 'root', '', 'epharmacy');

// Uploads files
if (isset($_POST['save'])) { // if save button on the form is clicked
    // name of the uploaded file

        $testid = $_POST['test_id'];
        $testname = $_POST['test_name'];
        $testdes = $_POST['test_description'];
        $testprice = $_POST['test_price'];

            $sql = "UPDATE `lab_test` SET `name` = '$testname', `description` = '$testdes', `price` = '$testprice' WHERE `testID` = '$testid'";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("Update Successfully!");
                        window.location = "lab.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("Update Failed");
                        window.location = "lab.php";
                     </script>
                    ';;
            }
}