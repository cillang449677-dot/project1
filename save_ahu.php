<?php
include "database.php";

$ahu = $_POST['ahu_no'];
$temp = $_POST['temperature'];
$hum = $_POST['humidity'];
$current = $_POST['current'];
$voltage = $_POST['voltage'];
$status = $_POST['status'];

// Simpan data realtime
$conn->query("INSERT INTO ahu_data 
(ahu_no,temperature,humidity,current,voltage,status)
VALUES ('$ahu','$temp','$hum','$current','$voltage','$status')");

// ===== Alarm Logic =====
if($temp > 28){
    $conn->query("INSERT INTO ahu_alarm
    (ahu_no,parameter,value,alarm_type,message)
    VALUES('$ahu','Temperature','$temp','HIGH','Temperature High')");
}

if($current > 20){
    $conn->query("INSERT INTO ahu_alarm
    (ahu_no,parameter,value,alarm_type,message)
    VALUES('$ahu','Current','$current','OVERLOAD','Motor Overload')");
}

if($status == "TRIP"){
    $conn->query("INSERT INTO ahu_alarm
    (ahu_no,parameter,value,alarm_type,message)
    VALUES('$ahu','Status','0','TRIP','AHU Trip')");
}

echo "OK";
?>
