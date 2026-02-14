<?php
include "database.php";

$result = $conn->query("SELECT * FROM ahu_alarm ORDER BY id DESC LIMIT 50");

echo "<h2>Alarm Logger</h2>";
echo "<table border='1'>";
echo "<tr>
<th>Time</th>
<th>AHU</th>
<th>Parameter</th>
<th>Value</th>
<th>Type</th>
<th>Message</th>
</tr>";

while($row=$result->fetch_assoc()){
    echo "<tr>
    <td>{$row['created_at']}</td>
    <td>AHU {$row['ahu_no']}</td>
    <td>{$row['parameter']}</td>
    <td>{$row['value']}</td>
    <td>{$row['alarm_type']}</td>
    <td>{$row['message']}</td>
    </tr>";
}
?>
