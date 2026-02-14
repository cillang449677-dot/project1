<?php
session_start();
include "database.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM users 
        WHERE username=? AND password=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){
    $data = $result->fetch_assoc();

    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    header("Location: dashboard.php");
} else {
    echo "Login gagal!";
}
?>
