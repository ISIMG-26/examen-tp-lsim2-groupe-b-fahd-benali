<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? 'list';
function jsonOut(bool $ok, string $message, array $extra = []): void
{
    echo json_encode(array_merge(['ok' => $ok, 'message' => $message], $extra));
    exit;
}
function requireAdmin(): void
{
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        jsonOut(false, 'Admin access required.');
    }
}

$db = getDB();

if ($method === 'GET') {

    if ($action === 'single') {
        $id   = (int)($_GET['id'] ?? 0);
        $stmt = $db->prepare(
            'SELECT p.*, c.name AS category_name, c.icon AS category_icon
             FROM products p JOIN categories c ON p.category_id = c.id
             WHERE p.id = ?'
        );
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if (!$product) jsonOut(false, 'Product not found.');
        $product['specs'] = json_decode($product['specs'] ?? '{}', true);
        jsonOut(true, 'OK', ['product' => $product]);
    }

    if ($action === 'categories') {
        $cats = $db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
        jsonOut(true, 'OK', ['categories' => $cats]);
    }

    $search   = trim($_GET['search']   ?? '');
    $category = trim($_GET['category'] ?? '');
    $sort     = $_GET['sort'] ?? 'name_asc';

    $where  = ['1=1'];
    $params = [];

    if ($search !== '') {
        $where[]  = '(p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)';
        $needle   = "%{$search}%";
        $params   = array_merge($params, [$needle, $needle, $needle]);
    }
    if ($category !== '' && $category !== 'all') {
        $where[]  = 'c.slug = ?';
        $params[] = $category;
    }

    $orderMap = [
        'name_asc'   => 'p.name ASC',
        'name_desc'  => 'p.name DESC',
        'price_asc'  => 'p.price ASC',
        'price_desc' => 'p.price DESC',
        'newest'     => 'p.created_at DESC',
    ];
    $order = $orderMap[$sort] ?? 'p.name ASC';

    $sql = "SELECT p.id, p.name, p.brand, p.price, p.stock, p.image_url,
                   c.name AS category_name, c.slug AS category_slug, c.icon AS category_icon
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY {$order}";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    jsonOut(true, 'OK', ['products' => $products, 'count' => count($products)]);
}

if ($method === 'POST' && $action === 'create') {
    requireAdmin();

    $name        = trim($_POST['name']        ?? '');
    $brand       = trim($_POST['brand']       ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price']    ?? 0);
    $stock       = (int)($_POST['stock']      ?? 0);
    $category_id = (int)($_POST['category_id']?? 0);
    $image_url   = trim($_POST['image_url']   ?? 'assets/placeholder.png');

    if (!$name || !$brand || $price <= 0 || !$category_id) {
        jsonOut(false, 'Name, brand, price and category are required.');
    }

    $stmt = $db->prepare(
        'INSERT INTO products (category_id, name, brand, description, price, stock, image_url)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$category_id, $name, $brand, $description, $price, $stock, $image_url]);

    jsonOut(true, 'Product created.', ['id' => $db->lastInsertId()]);
}

if ($method === 'POST' && $action === 'update_stock') {
    requireAdmin();

    $id    = (int)($_POST['id']    ?? 0);
    $stock = (int)($_POST['stock'] ?? -1);

    if (!$id || $stock < 0) jsonOut(false, 'Invalid parameters.');

    $stmt = $db->prepare('UPDATE products SET stock = ? WHERE id = ?');
    $stmt->execute([$stock, $id]);

    jsonOut(true, 'Stock updated.');
}

if ($method === 'POST' && $action === 'delete') {
    requireAdmin();

    $id = (int)($_POST['id'] ?? 0);
    if (!$id) jsonOut(false, 'Invalid product ID.');

    $stmt = $db->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$id]);

    jsonOut(true, 'Product deleted.');
}

jsonOut(false, 'Unknown action or method.');
