<?php
$host = 'localhost';
$username = 'root';
$password = '';
$db='todoapp';

$conn=mysqli_connect($host,$username,$password,$db);

if(!$conn){
    die("erorr:". mysqli_connect_error());
}
$sql="CREATE TABLE IF NOT EXISTS tasks (
    id INT(11) AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$result=mysqli_query($conn,$sql);