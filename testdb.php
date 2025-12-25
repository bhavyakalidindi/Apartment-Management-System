<?php
$conn = mysqli_connect("localhost", "root", "", "apartment_management");

if(!$conn){
    echo "❌ Connection failed: " . mysqli_connect_error();
} else {
    echo "✅ Database connected successfully!";
}
?>
