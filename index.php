<?php
session_start(); 
// Connect to DB
include "connect_db.php";
$title = "Todo App";

$query = "SELECT * FROM `tasks` ORDER BY id";
$result = mysqli_query($conn, $query);
?>

<?php include "header.php"?>
<body class="bg-light">
<div class="container mt-5">

    <!-- Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="text-center mb-4">Todo List 📝</h3>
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
            <form action="store_tasks.php" method="POST" class="d-flex gap-2 mb-4">
                <input name="task" type="text" class="form-control" placeholder="Add new todo" required>
                <button name="add_button" class="btn btn-primary px-4">Add</button>
            </form>

            <!-- Table -->
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>id</th>
                        <th>Tasks</th>
                        <th class="w-25">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)){?>
                    <tr>
                        <td><?php echo $row['id']?></td>
                        <td><?php echo $row['content']?></td>
                        <td>
                            <form class="d-inline" action="delete_task.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo $row['id']?>">
                                <button class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            <form class="d-inline" action="update.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo $row['id']?>">
                                <button class="btn btn-info btn-sm text-white">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php }?>
                </tbody>
            </table>

        </div>
    </div>

</div>
</body>
</html>