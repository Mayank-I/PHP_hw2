<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=$_POST['id'];

    $sql=$conn->prepare('delete from emp1 where id=?');
    $sql->bind_param('i',$id);
    if($sql->execute()){
        echo"data deleted successfully";
    }else{
        echo"not deleted";
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method='post'>
        ID:
        <input type="text" name="id">
        <br>
        
        <button type="submit">delete</button>
    </form>
</body>
</html>