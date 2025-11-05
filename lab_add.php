<?php
// connect to the database
$conn = mysqli_connect('localhost', 'root', '', 'epharmacy');

// Uploads files
if (isset($_POST['save'])) { // if save button on the form is clicked
    // name of the uploaded file

        $testid = $_POST['test_id'];
        $testname = $_POST['test_name'];
        $testdescription = $_POST['test_description'];
        $testprice = $_POST['test_price'];

            $sql = "INSERT INTO lab_test (testID, name, description, price) VALUES ('$testid','$testname','$testdescription','$testprice')";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("File Upload Successfully!");
                        window.location = "lab.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("Test ID Already Taken");
                        window.location = "lab.php";
                     </script>
                    ';;
            }
}