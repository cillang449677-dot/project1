<?php
include "config.php";

if(isset($_GET['ntu'])){

    $ntu = floatval($_GET['ntu']);
    $tanggal = date("d-m-Y");
    $waktu   = date("H:i:s");

    $sql = "INSERT INTO turbidity_db (ntu, tanggal, waktu, created_at)
            VALUES ('$ntu', '$tanggal', '$waktu', NOW())";

    if($conn->query($sql)){
        echo "OK";
    } else {
        echo "DB_ERROR";
    }

} else {
    echo "NO_DATA";
}
?>
