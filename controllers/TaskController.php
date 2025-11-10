<?php
require_once 'models/TaskModel.php';

class TaskController {
    private $model;

    public function __construct($db) {
        $this->model = new TaskModel($db);
    }

    public function handleRequest($method, $id = null) {
        header('Content-Type: application/json');

        switch($method) {

            // ================= GET =================
            case 'GET':
                if ($id) {
                    if (!$this->model->exists($id)) {
                        http_response_code(404);
                        echo json_encode(["error"=>"Task not found"]);
                        break;
                    }
                    $task = $this->model->getById($id);
                    echo json_encode($task);
                } else {
                    echo json_encode($this->model->getAll());
                }
                break;

            // ================= POST =================
            case 'POST':
                $data = json_decode(file_get_contents('php://input'), true);
                if (!$data) {
                    http_response_code(400);
                    echo json_encode(["error"=>"Invalid JSON"]);
                    break;
                }

                // Проверка обязательных полей
                if (empty($data['title']) || empty($data['description']) || empty($data['status']) || empty($data['due_date'])) {
                    http_response_code(400);
                    echo json_encode(["error"=>"Missing required fields"]);
                    break;
                }

                // Проверка статуса
                $valid_status = ['pending','in progress','completed'];
                if (!in_array($data['status'], $valid_status)) {
                    http_response_code(400);
                    echo json_encode(["error"=>"Invalid status value"]);
                    break;
                }

                // Проверка формата даты
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['due_date'])) {
                    http_response_code(400);
                    echo json_encode(["error"=>"Invalid date format, expected YYYY-MM-DD"]);
                    break;
                }

                if ($this->model->create($data)) {
                    http_response_code(201);
                    echo json_encode(["message" => "Task created"]);
                } else {
                    http_response_code(400);
                    echo json_encode(["error" => "Failed to create task"]);
                }
                break;

            // ================= PUT =================
            case 'PUT':
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(["error"=>"ID required"]);
                    break;
                }

                if (!$this->model->exists($id)) {
                    http_response_code(404);
                    echo json_encode(["error"=>"Task not found"]);
                    break;
                }

                $data = json_decode(file_get_contents('php://input'), true);
                if (!$data) {
                    http_response_code(400);
                    echo json_encode(["error"=>"Invalid JSON"]);
                    break;
                }

                // Проверка обязательных полей
                if (empty($data['title']) || empty($data['description']) || empty($data['status']) || empty($data['due_date'])) {
                    http_response_code(400);
                    echo json_encode(["error"=>"Missing required fields"]);
                    break;
                }

                // Проверка статуса
                $valid_status = ['pending','in progress','completed'];
                if (!in_array($data['status'], $valid_status)) {
                    http_response_code(400);
                    echo json_encode(["error"=>"Invalid status value"]);
                    break;
                }

                // Проверка формата даты
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['due_date'])) {
                    http_response_code(400);
                    echo json_encode(["error"=>"Invalid date format, expected YYYY-MM-DD"]);
                    break;
                }

                if ($this->model->update($id, $data)) {
                    echo json_encode(["message" => "Task updated"]);
                } else {
                    http_response_code(400);
                    echo json_encode(["error" => "Failed to update task"]);
                }
                break;

            // ================= DELETE =================
            case 'DELETE':
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(["error"=>"ID required"]);
                    break;
                }

                if (!$this->model->exists($id)) {
                    http_response_code(404);
                    echo json_encode(["error"=>"Task not found"]);
                    break;
                }

                if ($this->model->delete($id)) {
                    echo json_encode(["message" => "Task deleted"]);
                } else {
                    http_response_code(400);
                    echo json_encode(["error" => "Failed to delete task"]);
                }
                break;

            // ================= Default =================
            default:
                http_response_code(405);
                echo json_encode(["error" => "Method not allowed"]);
        }
    }
}
?>
