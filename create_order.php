<?php
require("connection.php");

$data = json_decode(file_get_contents('php://input'), true);

$product_id = $data['product_id'];
$customer_name = $data['customer_name'];
$quantity = $data['quantity'];

$result = $conn->query("SELECT price from products where id=$product_id");
$products = $result->fetch_assoc();
$price = $products['price'];

$product_price = $price * $quantity;

$conn->query("INSERT into orders (product_id, customer_name, quantity, total_price) values($product_id,'$customer_name',$quantity,$product_price)");

$response = [
    "success" => true,
    "message" => "Order Created",
    "order_id" => $conn->insert_id
];

echo json_encode($response);
