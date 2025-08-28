<?php
include __DIR__ . '/../database/db_connection1.php';
include __DIR__ . '/../core/funcation.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title=$_POST['title'];
    $content=$_POST['content'];


    $erorr=validate($title,$content);
    if(!empty($erorr)){
        setmessage('danger',$erorr);
        mysqli_close($conn);
        header('location:../index.php');
        exit;
    }

    $sql="INSERT INTO `tasks` (title,content,create_at) VALUES ('$title','$content',now())";


    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        setMessage('success','task add successfully');
        header('location:../index.php');
        exit;
    } else {
        setMessage('danger',mysqli_error($conn));
        mysqli_close($conn);
        header('location:../index.php');
        exit;
    }
    


}