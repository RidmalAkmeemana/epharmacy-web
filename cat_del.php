<?php
// connect to the database
$catid = $_REQUEST["id"];
$conn = mysqli_connect('localhost', 'root', '', 'epharmacy');
$sql = "DELETE FROM category WHERE catID = '$catid'";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("Delete Successfully!");
                        window.location = "cat.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("There Are Some Products You Cannot Delete this Category");
                        window.location = "cat.php";
                     </script>
                    ';;
            }