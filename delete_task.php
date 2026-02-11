<?php 
// Connect DB
include "connect_db.php";

session_start();

$id = $_POST['id'];
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($id)) {
    $query = "DELETE FROM `tasks` WHERE `id` = $id";
    mysqli_query($conn, $query);

    if(mysqli_affected_rows($conn) == 1) {
        $_SESSION['alert'] = "Task Deleted Succefully";
        mysqli_query($conn, "SET @count = 0");
        mysqli_query($conn, "UPDATE tasks SET id = @count:= @count + 1 ORDER BY id");
        mysqli_query($conn, "ALTER TABLE tasks AUTO_INCREMENT = 1");
    } else {
        $_SESSION['alert'] = "Error Task Not Deleted";

    }
}

//Redirection
header("location: index.php");
?>