<?php
// connect to the database
$tid = $_REQUEST["id"];
$conn = mysqli_connect('localhost', 'root', '', 'epharmacy');
$sql = "DELETE FROM lab_test WHERE testID = '$tid'";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("Delete Successfully!");
                        window.location = "lab.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("You Cannot Delete this Lab Test");
                        window.location = "lab.php";
                     </script>
                    ';;
            }