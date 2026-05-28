<?php
    require 'config.php';
    $pdostatement = $pdo->prepare("SELECT * FROM todo ORDER BY id");
    $pdostatement->execute();
    $result = $pdostatement->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="card">
        <div class="card-body">
            <h2>Todo Home Page</h2>
            <div>
                <a href="add.php" type="button"  class="btn btn-success">Create New</a>
            </div><br>
            <table class="table table-stripped">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i = 1;
                        if($result){
                            foreach($result as $value){
                                ?>
                                <tr>
                                    <td><?php echo $i;?></td>
                                    <td><?php echo $value['title']?></td>
                                    <td><?php echo $value['description']?></td>
                                    <td><?php echo date('Y-m-d',strtotime($value['created_at']))?></td>
                                    <td>
                                        <a type="button" href="edit.php?id=<?php echo $value['id'];?>" class="btn btn-warning">Edit</a>
                                        <a type="button" href="delete.php?id=<?php echo $value['id'];?>" class="btn btn-danger">Delete</a>
                                    </td>
                                </tr>
                                <?php
                                    $i++;
                            }
                        }
                        ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>