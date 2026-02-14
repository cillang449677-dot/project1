<?php

include "config.php";

$query = "SELECT 
            ntu,
            DATE(created_at) as tanggal,
            TIME(created_at) as waktu
          FROM turbidity_db
          ORDER BY id ASC";

$result = mysqli_query($conn, $query);

mysqli_query($conn, "UPDATE turbidity_db SET logging=1 WHERE id=1");


$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);


// ================================
// 2. Jika MySQL kosong → ambil dari ThingSpeak
// ================================

?>
