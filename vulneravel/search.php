<?php
declare(strict_types=1);

// Intentionally vulnerable training code. Use only in an isolated local lab.
header('Content-Type: application/json; charset=utf-8');

$db = new PDO('sqlite::memory:', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$db->exec('CREATE TABLE products (id INTEGER PRIMARY KEY, name TEXT NOT NULL)');
$db->exec("INSERT INTO products (name) VALUES ('Notebook'), ('Monitor'), ('Teclado')");

$name = $_GET['name'] ?? 'Notebook';
if (!is_string($name)) {
    http_response_code(400);
    echo json_encode(['error' => 'Precisa ser uma string'], JSON_THROW_ON_ERROR);
    exit;
}

$statement = $db->prepare('SELECT id, name FROM products WHERE name = :name');
$statement->execute(['name' => $name]);
$rows = $statement->fetchAll();

echo json_encode($rows, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
