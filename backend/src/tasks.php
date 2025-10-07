<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Nginx proxy handles CORS; kept permissive for safety
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Get latest 5 non-completed tasks
    $stmt = $pdo->prepare('SELECT id, title, description, created_at FROM task WHERE completed = 0 ORDER BY created_at DESC LIMIT 5');
    $stmt->execute();
    $rows = $stmt->fetchAll();
    echo json_encode(['tasks' => $rows]);
    exit;
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) {
        // fallback to form data
        $data = $_POST;
    }
    $title = isset($data['title']) ? trim($data['title']) : '';
    $description = isset($data['description']) ? trim($data['description']) : '';
    if ($title === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Title is required']);
        exit;
    }
    $stmt = $pdo->prepare('INSERT INTO task (title, description, completed, created_at) VALUES (:title, :description, 0, NOW())');
    $stmt->execute(['title'=>$title, 'description'=>$description]);
    $id = $pdo->lastInsertId();
    $stmt = $pdo->prepare('SELECT id, title, description, created_at FROM task WHERE id = :id');
    $stmt->execute(['id'=>$id]);
    $task = $stmt->fetch();
    http_response_code(201);
    echo json_encode(['task' => $task]);
    exit;
}

http_response_code(405);
echo json_encode(['error'=>'Method not allowed']);
