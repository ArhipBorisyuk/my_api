<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'config/Database.php';
require_once 'config/Auth.php';
require_once 'controllers/TaskController.php';
require_once 'models/TaskModel.php';

// =====================
// Проверка API-ключа
// =====================
$auth = new Auth();
$apiKey = $_SERVER['HTTP_X_API_KEY'] ?? null;

if (!$apiKey || !$auth->checkApiKey($apiKey)) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// =====================
// Подключение к базе
// =====================
$db = (new Database())->getConnection();
$controller = new TaskController($db);

// =====================
// Маршрутизация
// =====================
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');
$parts = explode('/', $uri);

// Ищем "tasks" в любом месте пути
$tasksIndex = array_search('tasks', $parts);

if ($tasksIndex === false) {
    http_response_code(404);
    echo json_encode(["error" => "Invalid URL"]);
    exit;
}

// Определяем id (если есть)
$id = $parts[$tasksIndex + 1] ?? null;

// Проверка метода
$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET','POST','PUT','DELETE'])) {
    http_response_code(405); // Method Not Allowed
    echo json_encode(["error" => "Invalid HTTP method"]);
    exit;
}

// =====================
// Обработка запроса
// =====================
$controller->handleRequest($method, $id);
