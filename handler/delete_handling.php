<?php
session_start();
include __DIR__ . '/../database/db_connection1.php';
include __DIR__ . '/../core/funcation.php';

if($_SERVER['REQUEST_METHOD']=='GET'){
    $id=$_GET['id'];

    $sql="SELECT * FROM `tasks` WHERE `id` ='$id'";
    $result=mysqli_query($conn,$sql);
    $row=mysqli_fetch_row($result);

    if(!$row){
        setMessage('danger','task dose not exists');
        mysqli_close($conn);
        header("location:../index.php");
    }
    else{
    $sql="DELETE FROM `tasks` WHERE `id`='$id'";
    mysqli_query($conn,$sql);
    mysqli_close($conn);

    setMessage('success','task deleted successfully');
    header('location:../index.php');
    exit;
}}
