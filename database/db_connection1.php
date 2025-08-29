<?php
$host = 'localhost';
$username = 'root';
$password = '';
$db='todoapp';

$conn=mysqli_connect($host,$username,$password,$db);

if(!$conn){
    die("erorr:". mysqli_connect_error());
}
