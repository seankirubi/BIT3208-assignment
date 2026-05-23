<?php

echo "<h1>Database Connection Test</h1>";

// Load environment variables from .env file
$envFile = __DIR__ . '/../../.env';
if (file_exists($envFile)) {
  $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
      list($key, $value) = explode('=', $line, 2);
      $_ENV[trim($key)] = trim($value);
    }
  }
}

// PostgreSQL Connection Details (from environment variables)
$host = $_ENV['DB_HOST'] ?? 'localhost';
$port = $_ENV['DB_PORT'] ?? '5432';
$database = $_ENV['DB_NAME'] ?? 'ecommerce_db';
$user = $_ENV['DB_USER'] ?? 'postgres';
$password = $_ENV['DB_PASSWORD'] ?? '';

try {
  // Create connection string
  $connection_string = "pgsql:host=$host;port=$port;dbname=$database;user=$user;password=$password";

  // Attempt connection using PDO
  $connection = new PDO($connection_string);

  echo "<p style='color: green;'><strong>✓ Database Connection Successful!</strong></p>";
  echo "<p>Connected to: <strong>$database</strong></p>";
  echo "<p>Server: <strong>$host:$port</strong></p>";

  // Test a simple query
  $query = $connection->query("SELECT version()");
  $version = $query->fetch(PDO::FETCH_ASSOC);
  echo "<p>PostgreSQL Version: <strong>" . $version['version'] . "</strong></p>";

} catch (PDOException $e) {
  echo "<p style='color: red;'><strong>✗ Connection Failed</strong></p>";
  echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>