<?php
include "config.php"; // file koneksi database

$query = "TRUNCATE TABLE turbidity_db";
$result = mysqli_query($conn, $query);

if($result){
    echo "success";
}else{
    echo "error";
}
?>
