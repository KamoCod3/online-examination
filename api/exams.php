<?php
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getDBConnection();

switch ($method) {
    case 'GET':
        // Get all exams or specific exam
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $stmt = $conn->prepare("SELECT e.*, u.username as created_by_name FROM exams e LEFT JOIN users u ON e.created_by = u.id WHERE e.id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $exam = $result->fetch_assoc();
            
            if ($exam) {
                // Get questions for this exam
                $qStmt = $conn->prepare("SELECT q.id, q.question, q.option1, q.option2, q.option3, q.option4, q.correct_answer FROM exam_questions eq JOIN questions q ON eq.question_id = q.id WHERE eq.exam_id = ?");
                $qStmt->bind_param("i", $id);
                $qStmt->execute();
                $qResult = $qStmt->get_result();
                $questions = [];
                while ($row = $qResult->fetch_assoc()) {
                    $questions[] = $row;
                }
                $exam['questions'] = $questions;
            }
            
            echo json_encode($exam ?: ['error' => 'Exam not found']);
        } else {
            $result = $conn->query("SELECT e.*, u.username as created_by_name, 
                (SELECT COUNT(*) FROM exam_questions WHERE exam_id = e.id) as question_count
                FROM exams e 
                LEFT JOIN users u ON e.created_by = u.id 
                ORDER BY e.created_at DESC");
            $exams = [];
            while ($row = $result->fetch_assoc()) {
                $exams[] = $row;
            }
            echo json_encode($exams);
        }
        break;
        
    case 'POST':
        // Create new exam
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['subject']) || !isset($data['title']) || !isset($data['marks']) || !isset($data['duration'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            break;
        }
        
        $subject = $conn->real_escape_string($data['subject']);
        $title = $conn->real_escape_string($data['title']);
        $marks = intval($data['marks']);
        $duration = intval($data['duration']);
        $createdBy = isset($data['created_by']) ? intval($data['created_by']) : null;
        
        $stmt = $conn->prepare("INSERT INTO exams (subject, title, marks, duration, created_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiii", $subject, $title, $marks, $duration, $createdBy);
        
        if ($stmt->execute()) {
            $examId = $conn->insert_id;
            echo json_encode([
                'success' => true,
                'exam' => [
                    'id' => $examId,
                    'subject' => $subject,
                    'title' => $title,
                    'marks' => $marks,
                    'duration' => $duration
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create exam']);
        }
        break;
        
    case 'PUT':
        // Update exam questions
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['exam_id']) || !isset($data['question_ids'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            break;
        }
        
        $examId = intval($data['exam_id']);
        $questionIds = $data['question_ids'];
        
        // Delete existing exam questions
        $deleteStmt = $conn->prepare("DELETE FROM exam_questions WHERE exam_id = ?");
        $deleteStmt->bind_param("i", $examId);
        $deleteStmt->execute();
        
        // Insert new exam questions
        $insertStmt = $conn->prepare("INSERT INTO exam_questions (exam_id, question_id) VALUES (?, ?)");
        foreach ($questionIds as $questionId) {
            $qId = intval($questionId);
            $insertStmt->bind_param("ii", $examId, $qId);
            $insertStmt->execute();
        }
        
        echo json_encode(['success' => true]);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>

