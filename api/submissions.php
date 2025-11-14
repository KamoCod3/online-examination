<?php
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getDBConnection();

switch ($method) {
    case 'GET':
        // Get submissions - filter by student_id or exam_id
        $studentId = isset($_GET['student_id']) ? intval($_GET['student_id']) : null;
        $examId = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : null;
        
        $query = "SELECT s.*, e.title as exam_title, e.subject as exam_subject, e.marks as total_marks, 
                  u.username as student_name, u.email as student_email 
                  FROM submissions s 
                  JOIN exams e ON s.exam_id = e.id 
                  JOIN users u ON s.student_id = u.id 
                  WHERE 1=1";
        
        $params = [];
        $types = "";
        
        if ($studentId) {
            $query .= " AND s.student_id = ?";
            $params[] = $studentId;
            $types .= "i";
        }
        
        if ($examId) {
            $query .= " AND s.exam_id = ?";
            $params[] = $examId;
            $types .= "i";
        }
        
        $query .= " ORDER BY s.submitted_at DESC";
        
        $stmt = $conn->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        
        $submissions = [];
        while ($row = $result->fetch_assoc()) {
            // Get answers for this submission
            $aStmt = $conn->prepare("SELECT question_id, answer FROM submission_answers WHERE submission_id = ?");
            $aStmt->bind_param("i", $row['id']);
            $aStmt->execute();
            $aResult = $aStmt->get_result();
            $answers = [];
            while ($aRow = $aResult->fetch_assoc()) {
                $answers[$aRow['question_id']] = $aRow['answer'];
            }
            $row['answers'] = $answers;
            $submissions[] = $row;
        }
        
        echo json_encode($submissions);
        break;
        
    case 'POST':
        // Submit exam
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['exam_id']) || !isset($data['student_id']) || !isset($data['answers'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            break;
        }
        
        $examId = intval($data['exam_id']);
        $studentId = intval($data['student_id']);
        $answers = $data['answers'];
        
        // Check if already submitted
        $checkStmt = $conn->prepare("SELECT id FROM submissions WHERE exam_id = ? AND student_id = ?");
        $checkStmt->bind_param("ii", $examId, $studentId);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows > 0) {
            http_response_code(409);
            echo json_encode(['error' => 'Exam already submitted']);
            break;
        }
        
        // Get exam questions and calculate score
        $examStmt = $conn->prepare("SELECT question_id FROM exam_questions WHERE exam_id = ?");
        $examStmt->bind_param("i", $examId);
        $examStmt->execute();
        $examResult = $examStmt->get_result();
        $questionIds = [];
        while ($row = $examResult->fetch_assoc()) {
            $questionIds[] = $row['question_id'];
        }
        
        // Calculate score
        $score = 0;
        $totalQuestions = count($questionIds);
        $marksPerQuestion = 0;
        
        if ($totalQuestions > 0) {
            $examInfoStmt = $conn->prepare("SELECT marks FROM exams WHERE id = ?");
            $examInfoStmt->bind_param("i", $examId);
            $examInfoStmt->execute();
            $examInfo = $examInfoStmt->get_result()->fetch_assoc();
            $marksPerQuestion = $examInfo['marks'] / $totalQuestions;
            
            foreach ($questionIds as $qId) {
                if (isset($answers[$qId])) {
                    $qStmt = $conn->prepare("SELECT correct_answer FROM questions WHERE id = ?");
                    $qStmt->bind_param("i", $qId);
                    $qStmt->execute();
                    $qResult = $qStmt->get_result()->fetch_assoc();
                    if ($qResult && $qResult['correct_answer'] === $answers[$qId]) {
                        $score += $marksPerQuestion;
                    }
                }
            }
        }
        
        $score = round($score);
        
        // Insert submission
        $subStmt = $conn->prepare("INSERT INTO submissions (exam_id, student_id, score) VALUES (?, ?, ?)");
        $subStmt->bind_param("iii", $examId, $studentId, $score);
        $subStmt->execute();
        $submissionId = $conn->insert_id;
        
        // Insert answers
        $ansStmt = $conn->prepare("INSERT INTO submission_answers (submission_id, question_id, answer) VALUES (?, ?, ?)");
        foreach ($answers as $qId => $answer) {
            $qIdInt = intval($qId);
            $ansStmt->bind_param("iis", $submissionId, $qIdInt, $answer);
            $ansStmt->execute();
        }
        
        echo json_encode([
            'success' => true,
            'submission' => [
                'id' => $submissionId,
                'score' => $score
            ]
        ]);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>

