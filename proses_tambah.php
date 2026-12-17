<?php
include"koneksi.php";

$username = $_POST['input_username'];
$password = $_POST['input_password'];
$role = $_POST['input_role'];

$query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
$eksekusi = mysqli_query($koneksi, $query);

if ($eksekusi) {
  header("Location: data_users.php");
} else {
  echo "gagal menyimpan data ke lemari besi mysql!";
}
?>