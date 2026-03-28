<?php
require_once 'config.php';

$response = ['success' => false, 'message' => ''];

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid input');
    }
    
    // Validate required fields
    $required = ['full_name', 'email', 'phone', 'college'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            throw new Exception("$field is required");
        }
    }
    
    // Validate email
    if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }
    
    // Validate phone (10 digits)
    if (!preg_match('/^\d{10}$/', $input['phone'])) {
        throw new Exception('Phone number must be 10 digits');
    }
    
    // Check for duplicate email
    $stmt = $pdo->prepare("SELECT id FROM registrations WHERE email = ?");
    $stmt->execute([$input['email']]);
    if ($stmt->fetch()) {
        throw new Exception('Email already registered');
    }
    
    // Insert registration
    $stmt = $pdo->prepare("
        INSERT INTO registrations (full_name, email, phone, college, team_name) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([
        $input['full_name'],
        $input['email'],
        $input['phone'],
        $input['college'],
        $input['team_name'] ?? null
    ]);
    
    $response['success'] = true;
    $response['message'] = 'Registration successful! Check your email for confirmation.';
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>