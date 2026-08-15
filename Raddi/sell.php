<?php
include "database.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$weight = $_POST['weight'];

$sql = "INSERT INTO pickup_requests (name, phone, address, paper_weight)
VALUES ('$name','$phone','$address','$weight')";

if(mysqli_query($conn,$sql)){

echo "<script>
alert('Pickup request submitted successfully!');
window.location.href='index.php';
</script>";

}else{

echo "Error: " . mysqli_error($conn);

}

?>