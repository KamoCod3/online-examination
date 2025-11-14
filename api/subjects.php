<?php
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getDBConnection();

switch ($method) {
    case 'GET':
        // Get all subjects
        $result = $conn->query("SELECT s.name, 
            (SELECT COUNT(*) FROM exams WHERE subject = s.name) as exam_count
            FROM subjects s 
            ORDER BY s.name");
        $subjects = [];
        while ($row = $result->fetch_assoc()) {
            $subjects[] = $row;
        }
        echo json_encode($subjects);
        break;
        
    case 'POST':
        // Create new subject
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Subject name required']);
            break;
        }
        
        $name = $conn->real_escape_string($data['name']);
        
        // Check if subject already exists
        $check = $conn->prepare("SELECT id FROM subjects WHERE name = ?");
        $check->bind_param("s", $name);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            http_response_code(409);
            echo json_encode(['error' => 'Subject already exists']);
            break;
        }
        
        $stmt = $conn->prepare("INSERT INTO subjects (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'subject' => ['name' => $name]]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create subject']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>

