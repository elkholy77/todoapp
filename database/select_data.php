<?php
include 'db_connection1.php';
$sql = "SELECT * FROM tasks";
$tasks = mysqli_query($conn, $sql);
mysqli_close($conn);
