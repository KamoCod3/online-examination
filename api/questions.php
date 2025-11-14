<?php
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getDBConnection();

switch ($method) {
    case 'GET':
        // Get all questions or filter by subject
        $subject = isset($_GET['subject']) ? $conn->real_escape_string($_GET['subject']) : null;
        
        if ($subject) {
            $stmt = $conn->prepare("SELECT * FROM questions WHERE subject = ? ORDER BY created_at DESC");
            $stmt->bind_param("s", $subject);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $result = $conn->query("SELECT * FROM questions ORDER BY created_at DESC");
        }
        
        $questions = [];
        while ($row = $result->fetch_assoc()) {
            $questions[] = $row;
        }
        echo json_encode($questions);
        break;
        
    case 'POST':
        // Create new question
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['question']) || !isset($data['subject']) || !isset($data['option1']) || 
            !isset($data['option2']) || !isset($data['option3']) || !isset($data['option4']) || 
            !isset($data['correct_answer'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            break;
        }
        
        $question = $conn->real_escape_string($data['question']);
        $subject = $conn->real_escape_string($data['subject']);
        $option1 = $conn->real_escape_string($data['option1']);
        $option2 = $conn->real_escape_string($data['option2']);
        $option3 = $conn->real_escape_string($data['option3']);
        $option4 = $conn->real_escape_string($data['option4']);
        $correctAnswer = $conn->real_escape_string($data['correct_answer']);
        $createdBy = isset($data['created_by']) ? intval($data['created_by']) : null;
        
        $stmt = $conn->prepare("INSERT INTO questions (question, subject, option1, option2, option3, option4, correct_answer, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssi", $question, $subject, $option1, $option2, $option3, $option4, $correctAnswer, $createdBy);
        
        if ($stmt->execute()) {
            $questionId = $conn->insert_id;
            echo json_encode([
                'success' => true,
                'question' => [
                    'id' => $questionId,
                    'question' => $question,
                    'subject' => $subject
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create question']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>

