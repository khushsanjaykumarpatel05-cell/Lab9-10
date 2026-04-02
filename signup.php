<?php
include 'db.php';

$firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
$lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$province = mysqli_real_escape_string($conn, $_POST['province']);
$postalcode = mysqli_real_escape_string($conn, $_POST['postalcode']);

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (firstname, lastname, username, email, password, address, city, province, postalcode) 
        VALUES ('$firstname', '$lastname', '$username', '$email', '$hashedPassword', '$address', '$city', '$province', '$postalcode')";

if (mysqli_query($conn, $sql)) {
    header('Location: welcome.php');
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>