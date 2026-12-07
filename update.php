<?php

  require 'vendor/autoload.php';

  use App\Product;
  use App\Application;
  use App\SQLiteConnection;


  $conn = new SQLiteConnection();
  $pdo = $conn->connect();

  $sqliteP = new Product($pdo);
  $sqliteA = new Application($pdo);

  $method = $_SERVER['REQUEST_METHOD'];
  $data = json_decode(file_get_contents('php://input'), true);

  $res = -1;

  if ($method === 'POST') {
    // Existing POST logic for activate/deactivate
    if (!isset($data['id'])) {
      $res = -1;
    } elseif (!isset($data['actiu'])) {
      $res = -2;
    } elseif($data['id'] == 0) {
      $res = $sqliteP->deactivateProducts();
      $sqliteA->setLastChangeDate();
    } else {
      $res = $sqliteP->activateProduct($data['id'], $data['actiu']);
    }
  } elseif ($method === 'PUT') {
    // New PUT logic for updating products
    if (!isset($data['id']) || !isset($data['name']) || !isset($data['id_category'])) {
      $res = -1;
    } else {
      $res = $sqliteP->updateProduct($data['id'], $data['name'], $data['id_category']);
      if ($res) {
        $sqliteA->setLastChangeDate();
      }
    }
  } elseif ($method === 'DELETE') {
    // New DELETE logic for deleting products
    if (!isset($data['id'])) {
      $res = -1;
    } else {
      $res = $sqliteP->deleteProduct($data['id']);
      if ($res) {
        $sqliteA->setLastChangeDate();
      }
    }
  }

  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($res);
