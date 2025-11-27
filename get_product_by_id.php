<?php

require("connection.php");

$id = $_GET['id'];

$result = $conn->query("SELECT * from products where id =$id");

$product = $result->fetch_assoc();

echo json_encode($product);
