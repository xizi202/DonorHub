<?php
require 'includes/db.php';
$result = $conn->query("SELECT blood_group, SUM(quantity_ml) AS total FROM Inventory GROUP BY blood_group");
$data = ['labels'=>[], 'values'=>[]];
while($r=$result->fetch_assoc()){
  $data['labels'][] = $r['blood_group'];
  $data['values'][] = $r['total'];
}
header('Content-Type: application/json');
echo json_encode($data);
?>
