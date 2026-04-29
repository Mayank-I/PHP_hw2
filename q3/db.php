<?php
$localhost='localhost';
$username='root';
$password='';
$db_name='employee_db';

$conn=new mysqli($localhost,$username,$password,$db_name);
if($conn){
    echo "connected successfully";

}else{
    echo"not connected";
}

?>