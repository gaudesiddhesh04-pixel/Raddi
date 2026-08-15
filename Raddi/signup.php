<?php

include "database.php";

$name=$_POST['name'];
$email=$_POST['email'];
$password=password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql="INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')";

if(mysqli_query($conn,$sql)){
echo "<script>
alert('Signup successful!');
window.location.href='login.php';
</script>";
}

?>