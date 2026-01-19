<?php
require_once '../includes/database.php';

$database = new Database();
$conn = $database->connect();

if ($conn) {
  echo "✅ Connected to PostgreSQL successfully!\n\n";

  try {
    $query = "SELECT COUNT(*) as count FROM products";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "📦 Total products in database: " . $result['count'] . "\n";
  } catch (PDOException $e) {
    echo "❌ Error querying database: " . $e->getMessage() . "\n";
  }
} else {
  echo "❌ Failed to connect to PostgreSQL\n";
}
