<?php


require_once "db.php";

class TaskController {

    
    public static function index($pdo) {
        $stmt = $pdo->query("SELECT * FROM tasks");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
    }

    public static function show($pdo, $id) {

        $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);
        echo $task ? json_encode($task, JSON_UNESCAPED_UNICODE) : json_encode(["error" => "Task not found"]);
    }

    public static function store($pdo) {

    header('Content-Type: application/json; charset=utf-8');
       
    $raw_input = file_get_contents("php://input");
    
    // Декодируем JSON сначала как есть
    $data = json_decode($raw_input, true);
    
    // Если декодирование не удалось, пробуем конвертировать из Windows-1251
    if ($data === null) {
        // Конвертируем из Windows-1251 в UTF-8
        $utf8_input = mb_convert_encoding($raw_input, 'UTF-8', 'Windows-1251');
        $data = json_decode($utf8_input, true);
    }
    
    if ($data === null) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON data"], JSON_UNESCAPED_UNICODE);
        return;
    }
    
    // Валидация
    if (!isset($data['title']) || trim($data['title']) === '') {
        http_response_code(400);
        echo json_encode(['error' => 'Title is required'], JSON_UNESCAPED_UNICODE);
        return;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)");
        $stmt->execute([
            $data["title"], 
            $data["description"] ?? null, 
            $data["status"] ?? "pending"
        ]);

        http_response_code(201);
        echo json_encode([
            "message" => "Task created", 
            "id" => $pdo->lastInsertId()
        ], JSON_UNESCAPED_UNICODE);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["error" => "Database error"], JSON_UNESCAPED_UNICODE);
    }
     

    }

    public static function update($pdo, $id) {


        
        $raw_input = file_get_contents("php://input");
        
        // Декодируем JSON сначала как есть
        $data = json_decode($raw_input, true);
        
        // Если декодирование не удалось, пробуем конвертировать из Windows-1251
        if ($data === null) {
            // Конвертируем из Windows-1251 в UTF-8
            $utf8_input = mb_convert_encoding($raw_input, 'UTF-8', 'Windows-1251');
            $data = json_decode($utf8_input, true);
        }
        
        if ($data === null) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid JSON data"], JSON_UNESCAPED_UNICODE);
            return;
        }


        $stmt = $pdo->prepare("UPDATE tasks SET title=?, description=?, status=? WHERE id=?");
        $stmt->execute([
            $data["title"] ?? null,
            $data["description"] ?? null,
            $data["status"] ?? "pending",
            $id
        ]);

        echo json_encode(["message" => "Task updated"], JSON_UNESCAPED_UNICODE);
    }

    public static function destroy($pdo, $id) {
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id=?");
        $stmt->execute([$id]);

        echo json_encode(["message" => "Task deleted"], JSON_UNESCAPED_UNICODE);
    }
}
