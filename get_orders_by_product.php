<?php

require("connection.php");

$product_id = $_GET['product_id'];

$result = $conn->query("SELECT * from orders where product_id = $product_id order by id desc limit 10");

$orders = [];

$o = $result->fetch_assoc();

while ($o != null) {
    $orders[] = $o;
    $o = $result->fetch_assoc();
}

echo json_encode($orders);
