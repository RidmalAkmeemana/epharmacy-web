<?php
// connect to the database
$pid = $_REQUEST["id"];
$conn = mysqli_connect('localhost', 'root', '', 'epharmacy');
$sql = "DELETE FROM product WHERE prodID = '$pid'";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("Delete Successfully!");
                        window.location = "products.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("You Cannot Delete this Product");
                        window.location = "products.php";
                     </script>
                    ';;
            }