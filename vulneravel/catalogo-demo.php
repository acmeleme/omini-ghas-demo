<?php
declare(strict_types=1);

// Intentionally vulnerable demo. Isolated lab only; never deploy publicly.
header('Content-Type: text/html; charset=utf-8');

$db = new PDO('sqlite::memory:', null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$db->exec('CREATE TABLE products (id INTEGER PRIMARY KEY, name TEXT NOT NULL)');
$db->exec("INSERT INTO products (name) VALUES ('Notebook'), ('Monitor'), ('Teclado')");

$search = $_GET['search'] ?? '';
if (!is_string($search)) {
    http_response_code(400);
    echo 'search must be a string';
    exit;
}

$statement = $db->prepare('SELECT id, name FROM products WHERE name LIKE :search');
$statement->execute(['search' => '%' . $search . '%']);
$products = $statement->fetchAll();

echo '<!doctype html><html lang="pt-BR"><meta charset="utf-8">';
echo '<title>Catalogo - laboratorio</title>';
echo '<h1>Busca de produtos</h1>';
echo '<form method="get"><input name="search"><button>Buscar</button></form>';
echo '<p>Termo pesquisado: ' . htmlspecialchars($search, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
echo '<ul>';
foreach ($products as $product) {
    echo '<li>' . htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') . '</li>';
}
echo '</ul></html>';