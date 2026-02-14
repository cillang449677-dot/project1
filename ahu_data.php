<?php
require "../config/database.php";

$data=[];

$q=$conn->query("SELECT * FROM ahu_log ORDER BY id DESC LIMIT 20");

while($r=$q->fetch_assoc()){
 $data[]=$r;
}

echo json_encode($data);
