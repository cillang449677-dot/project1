<?php
include "database.php";

$ahu = $_GET['ahu'];

$result = $conn->query("
SELECT * FROM ahu_data 
WHERE ahu_no='$ahu'
ORDER BY id DESC LIMIT 30
");

$data=[];

while($row=$result->fetch_assoc()){
    $data[]=$row;
}

echo json_encode(array_reverse($data));
?>
