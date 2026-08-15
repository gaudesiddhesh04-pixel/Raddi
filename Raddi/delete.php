<?php

include "database.php";

$id=$_GET['id'];

$sql="DELETE FROM pickup_requests WHERE id=$id";

mysqli_query($conn,$sql);

header("Location: admin.php");

?>