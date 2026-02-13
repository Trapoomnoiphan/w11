<?php
include("connectdb.php");

$id = $_GET['id'];
$sql = "DELETE FROM author WHERE author_id='$id'";
mysqli_query($conn,$sql);

header("location:author_list.php");
?>
