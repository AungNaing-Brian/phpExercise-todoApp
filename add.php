<?php
    require 'config.php';
    if($_POST){
        $title = $_POST['title'];
        $desc = $_POST['description'];
        $sql = "INSERT INTO todo(title,description) VALUES (:title,:description)";
        $pdostatement=$pdo->prepare($sql);
        $result= $pdostatement->execute(
            array(
                ':title'=>$title,
                ':description'=>$desc
            )
            );

            if($result){
                echo "<script>alert('New Todo is added');window.location.href='index.php'</script>";
            }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <div class="card">
        <div class="card-body">
            <h2>Create New ToDo</h2>
            <form action="add.php" method="post" class="">
                <div class="form-group">
                    <label for="">Title</label>
                    <input type="text" class="form-control" name="title" value="" required>
                </div>
                <div class="form-group">
                    <label for="">Description</label>
                    <textarea name="description" id="" class="form-control" rows="8" cols="80"></textarea>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn btn-primary" name="" value="SUBMIT">
                    <a type="button" name="" href="index.php" class="btn btn-warning">Back</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>