<?php 
// Connectio
include "connect_db.php";

session_start();

$id = $_POST['id'];
$content = trim(htmlspecialchars(strip_tags($_POST['content'])));



if($content != '') {
    $query = "UPDATE IGNORE `tasks` SET `content` = '$content' WHERE id = $id";
    mysqli_query($conn, $query);

    if(mysqli_affected_rows($conn) == 1){
        $_SESSION['alert'] = "The Task Updated Succefully"; 
    } else if(mysqli_affected_rows($conn) == 0) {
        $_SESSION['alert'] = "The Task Is Already Exists";
    } else {
        $_SESSION['alert'] = "The Task Was Not Updated";
    }

    header("location: index.php");
} else {
    $_SESSION['alert'] = "Task is Empty";
}
?>