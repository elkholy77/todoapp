<?php
include __DIR__ . '/../database/db_connection1.php';
include __DIR__ . '/../core/funcation.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title=$_POST['title'];
    $content=$_POST['content'];
    $id=$_POST['id'];

        $erorr=validate($title,$content);
        if(!empty($erorr)){
        setmessage('danger',$erorr);
        mysqli_close($conn);
        header('location:../index.php');
        exit;
    }
    $sql="SELECT * FROM `tasks` WHERE `id` ='$id'";
    $result=mysqli_query($conn,$sql);
    $row=mysqli_fetch_row($result);

    if(!$row){
        setMessage('danger','task dose not exists');
        mysqli_close($conn);
        header("location:../index.php");
        exit;
    }
    $sql="UPDATE `tasks` SET `title`='$title',`content`='$content' WHERE `id`='$id'";
    $result=mysqli_query($conn,$sql);
    mysqli_close($conn);
    
    setMessage("success","task updated successfully");
    header("location:../index.php");
    exit;

}