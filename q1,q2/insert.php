<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=$_POST['id'];
    $name=$_POST['name'];
    $jobtitle=$_POST['jobtitle'];
    $salary=$_POST['salary'];
    

    $sql=$conn->prepare('insert into emp1(id,name,jobtitle,salary)values(?,?,?,?)');
    $sql->bind_param('issd',$id,$name,$jobtitle,$salary);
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
        ID:
        <input type="text" name='id'>
        <br>
        NAME:
        <input type="text" name="name">
        <br>
        JOB TITLE:
        <input type="text" name='jobtitle'>
        <br>
        SALARY:
        <input type="text" name="salary">
        <br>
        <br>
        <button type="submit">Insert</button>
    </form>
</body>
</html>