<?php

  require 'vendor/autoload.php';

  use App\Product;
  use App\SQLiteConnection;

  $conn = new SQLiteConnection();
  $pdo = $conn->connect();

  $sqliteP = new Product($pdo);

  $productId = isset($_GET['id']) ? intval($_GET['id']) : null;

  if (!$productId) {
    http_response_code(400);
    echo json_encode(['error' => 'Product ID required']);
    exit;
  }

  $product = $sqliteP->getProductById($productId);

  if (!$product) {
    http_response_code(404);
    echo json_encode(['error' => 'Product not found']);
    exit;
  }

  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($product);
