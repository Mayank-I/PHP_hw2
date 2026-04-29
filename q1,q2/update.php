<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=$_POST['id'];
    $salary=$_POST['salary'];

    $sql=$conn->prepare('update emp1 set salary=? where id=?');
    $sql->bind_param('di',$salary,$id);
    if($sql->execute()){
        echo"data updated successfully";
    }else{
        echo"not updated";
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
        SALARY:
        <input type="text" name="salary">
        <br>
        <br>
        <button type="submit">Update</button>
    </form>
</body>
</html>