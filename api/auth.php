<?php
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getDBConnection();

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['email']) || !isset($data['password']) || !isset($data['role'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    $email = $conn->real_escape_string($data['email']);
    $password = $data['password'];
    $role = $conn->real_escape_string($data['role']);
    $passwordHash = hash('sha256', $password);
    
    $stmt = $conn->prepare("SELECT id, username, email, role FROM users WHERE email = ? AND password_hash = ? AND role = ?");
    $stmt->bind_param("sss", $email, $passwordHash, $role);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if ($user) {
        echo json_encode([
            'success' => true,
            'user' => $user
        ]);
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid credentials']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>

