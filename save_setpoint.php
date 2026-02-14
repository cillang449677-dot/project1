<?php
include 'database.php';

$sp_turbidity = $_POST['sp_turbidity'];
$sp_tank1 = $_POST['sp_tank1'];
$sp_tank2 = $_POST['sp_tank2'];

$conn->query("UPDATE alarm_setpoint SET set_value='$sp_turbidity' WHERE parameter='turbidity'");
$conn->query("UPDATE alarm_setpoint SET set_value='$sp_tank1' WHERE parameter='tank1'");
$conn->query("UPDATE alarm_setpoint SET set_value='$sp_tank2' WHERE parameter='tank2'");

header("Location: dashboard.php");
?>
