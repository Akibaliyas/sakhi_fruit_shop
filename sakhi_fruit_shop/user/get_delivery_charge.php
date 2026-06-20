<?php
require_once '../includes/config.php';

if(isset($_GET['city_id'])) {
    $city_id = (int)$_GET['city_id'];
    $charge = getDeliveryCharge($city_id);
    echo json_encode(['charge' => $charge]);
} else {
    echo json_encode(['charge' => 0]);
}
?>