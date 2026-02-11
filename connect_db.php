<?php
// Connect to DB
try{
    $conn = mysqli_connect("localhost", "root", "", "todoapp");
} catch (Exception $error) {
    echo $error;
}


?>