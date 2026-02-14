<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "root";
$pass = "";
$db = "monitoring_db";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die(json_encode(["error" => "Connection failed"]));
}

// Ambil 20 data terakhir berdasarkan waktu
$sql = "SELECT timestamp, kw_panel, kwh_panel FROM data_candy5 ORDER BY timestamp DESC LIMIT 20";
$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $data[] = [
      "label" => date("H:i", strtotime($row['timestamp'])),
      "power" => (float)$row['kw_panel'],
      "energy" => (float)$row['kwh_panel']
    ];
  }
  $data = array_reverse($data); // urutkan berdasarkan waktu naik
}

echo json_encode($data);
$conn->close();
