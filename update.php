<?php 
include "header.php";
include "connect_db.php";

$id = $_POST['id'];
$query = "SELECT `content` FROM `tasks` WHERE id = $id";
$result = mysqli_query($conn, $query);
$task = mysqli_fetch_assoc($result)['content'];
?>

<body class="bg-light">
<div class="container mt-5">

    <!-- Card -->
    <div class="card shadow-sm">
        <div class="card-body">

        <h3 class="text-center mb-4">Edit Task  <i class="bi bi-pencil-square"></i></h3>
        <?php 
            if(isset($_SESSION['alert'])) {
                echo "
                <div class=\"alert alert-success text-center\" role=\"alert\">
                    ".$_SESSION['alert']."
                </div>
                ";
                unset($_SESSION['alert']);
            }
        ?>

            <!-- Form -->
            <form action="update_task.php" method="POST" class="d-flex gap-2 mb-4">
                <input type="hidden" name="id" value="<?php echo $_POST['id']?>">
                <input value="<?php echo $task ?>" name="content" type="text" class="form-control" placeholder="Add new todo" required>
                <button name="add_button" class="btn btn-primary px-4">Update</button>
            </form>
        </div>
    </div>
</div>
</body>