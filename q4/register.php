<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $cpassword=$_POST['cpassword'];
    $jobtitle=$_POST['jobtitle'];

    if(empty($name)||empty($email)||empty($password)||empty($cpassword)||empty($jobtitle)){
        echo"<script>alert('fields required')</script>";
    }else{
      if($password!=$cpassword){
        echo"<script>alert('password doesnot match')</script>";
      }
     if (!filter_var($email,FILTER_VALIDATE_EMAIL)) {
            echo"<script>alert('wrong email format')</script>";
        }
        else{
            $hashed_pass=password_hash($password,PASSWORD_BCRYPT);
            $sql=$conn->prepare('insert into register(fullname,email,password,jobtitle)values(?,?,?,?)');
            $sql->bind_param('ssss',$name,$email,$hashed_pass,$jobtitle);
            if ($sql->execute()) {
               echo"you have registered successfully";
            }else{
                echo"email already exist";
            }
    }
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
        FULL NAME:
        <input type="text" name='name'>
        <br>
        EMAIL:
        <input type="text" name='email'>;
        <br>
        PASSWORD:
        <input type="password" name='password'>
        <br>
        CONFIRM PASSWORD:
        <input type="password" name='cpassword'>
        <br>
        Job Title:
        <input type="text" name='jobtitle'>
        <br>
        <br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>