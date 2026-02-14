<?php
include "config.php";

if(isset($_GET['ntu'])){

    $ntu = floatval($_GET['ntu']);

    date_default_timezone_set("Asia/Makassar");
    $tanggal = date("Y-m-d");
    $waktu   = date("H:i:s");

    $sql = "INSERT INTO turbidity_db (ntu,tanggal,waktu)
            VALUES ('$ntu','$tanggal','$waktu')";

    if($conn->query($sql)){
        echo "Data saved";
    }else{
        echo "Error";
    }

}else{
    echo "No data";
}
?>
