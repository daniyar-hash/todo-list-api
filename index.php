<?php
// Установка заголовка UTF-8 для всех ответов
header('Content-Type: application/json; charset=utf-8');
mb_internal_encoding('UTF-8');

require_once "TaskController.php";

$method = $_SERVER["REQUEST_METHOD"];
$uri = explode("/", trim($_SERVER["REQUEST_URI"], "/"));

if ($uri[0] !== "tasks") {
    http_response_code(404);
    echo json_encode(["error" => "Not found"]);
    exit;
}

$id = $uri[1] ?? null;

switch ($method) {
    case "GET":
        $id ? TaskController::show($pdo, $id) : TaskController::index($pdo);
        break;
    case "POST":
        TaskController::store($pdo);
        break;
    case "PUT":
        if ($id) TaskController::update($pdo, $id);
        break;
    case "DELETE":
        if ($id) TaskController::destroy($pdo, $id);
        break;
    default:
        http_response_code(405);
        echo json_encode(["error" => "Method not allowed"]);
}





?>