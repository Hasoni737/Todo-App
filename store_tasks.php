<?php
session_start();

// Connect to DB
include "connect_db.php";

// Check if the request is POST and if the task exists
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task'])){
    // Delete spaces from Leading et Trailing And delete html syntax
    $task = trim(htmlspecialchars(strip_tags($_POST['task'])));
    if($task != '') {
        $query = "INSERT IGNORE INTO tasks(content) VALUES ('$task')";
        mysqli_query($conn, $query);
        // he return 1 if the task added
        // 0 if exists if we use IGNORE
        // -1 if the task not added
        if(mysqli_affected_rows($conn) == 1){
            $_SESSION['alert'] = "The Task Added Succefully"; 
        } else if(mysqli_affected_rows($conn) == 0) {
            $_SESSION['alert'] = "The Task Is Already Exists";
        } else {
            $_SESSION['alert'] = "The Task Was Not Added";
        }

        header("location: index.php");
    } else {
        $_SESSION['alert'] = "Task is Empty";
    }
}
?>