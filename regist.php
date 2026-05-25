<?php

include "koneksi.php";

$name     = $_POST['name'];
$email    = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO tb_tes (name, email, password)
VALUES ('$name', '$email', '$password')";

$query = mysqli_query($conn, $sql);

if($query){
    echo "Registrasi berhasil";
}else{
    echo "Error : " . mysqli_error($conn);
}
?>