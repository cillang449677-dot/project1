<?php
include "database.php";

$result = $conn->query("
SELECT * FROM ahu_data 
WHERE id IN (
    SELECT MAX(id) FROM ahu_data GROUP BY ahu_no
)
ORDER BY ahu_no ASC
");

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>
