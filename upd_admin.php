<?php
// connect to the database
$conn = mysqli_connect('localhost', 'root', '', 'epharmacy');

// Uploads files
if (isset($_POST['save'])) { // if save button on the form is clicked
    // name of the uploaded file

        $aid = $_POST['ad_id'];
        $aname = $_POST['ad_name'];
        $uname = $_POST['u_name'];
        $upassword =  md5($_POST['password']);
            $sql = "UPDATE `admin` SET `name` = '$aname', `username` = '$uname', `password` = '$upassword' WHERE `user_id` = '$aid'";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("Update Successfully!");
                        window.location = "add_admin.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("Update Failed");
                        window.location = "add_admin.php";
                     </script>
                    ';;
            }

}

if (isset($_POST['add'])) { // if save button on the form is clicked
    // name of the uploaded file

        $aname = $_POST['ad_name'];
        $uname = $_POST['u_name'];
        $status = "administrator";
        $upassword =  md5($_POST['password']);

            $sql = "INSERT INTO admin (name, username, password, status) VALUES ('$aname','$uname','$upassword','$status')";
            if (mysqli_query($conn, $sql)) 
            {
                
                echo '<script type = "text/javascript">
                            alert("Update Successfully!");
                        window.location = "add_admin.php";
                     </script>
                    ';;
            }
            else
            {
                echo '<script type = "text/javascript">
                            alert("Update Failed");
                        window.location = "add_admin.php";
                     </script>
                    ';;
            }

}