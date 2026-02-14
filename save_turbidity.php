<?php
include "config.php";

if(isset($_POST['ntu'])){

    $ntu = $_POST['ntu'];

    $sql = "INSERT INTO turbidity_db (ntu, created_at)
            VALUES ('$ntu', NOW())";

    if($conn->query($sql)){
        echo "OK";
    }else{
        echo "Error";
    }
}
?>
