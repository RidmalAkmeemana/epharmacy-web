<?php
// connect to the database
$plid = $_REQUEST["id"];
$conn = mysqli_connect('localhost', 'root', '', 'epharmacy');
$sql = "DELETE FROM diet_plan WHERE planID = '$plid'";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("Delete Successfully!");
                        window.location = "diet.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("You Cannot Delete this");
                        window.location = "diet.php";
                     </script>
                    ';;
            }