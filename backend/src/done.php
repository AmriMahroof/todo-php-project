<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once __DIR__ . '/db.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

if (!isset($input['id'])) {
    http_response_code(400);
    echo json_encode(['error'=>'Missing id']);
    exit;
}

$id = (int)$input['id'];
$stmt = $pdo->prepare('UPDATE task SET completed = 1 WHERE id = :id');
$stmt->execute(['id'=>$id]);

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(['error'=>'Task not found']);
    exit;
}

echo json_encode(['ok'=>true]);
