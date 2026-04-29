<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=$_POST['name'];
    $position=$_POST['position'];
    $salary=$_POST['salary'];
    

    $sql=$conn->prepare('insert into employees(name,position,salary)values(?,?,?)');
    $sql->bind_param('ssd',$name,$position,$salary);
    if($sql->execute()){
        echo"data inserted successfully";
    }else{
        echo"data not inserted";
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
        NAME:
        <input type="text" name="name">
        <br>
        POSITION:
        <input type="text" name='position'>
        <br>
        SALARY:
        <input type="text" name="salary">
        <br>
        <br>
        <button type="submit">Insert</button>
    </form>
</body>
</html>