<?php
header('Content-Type: application/json');

// Enable error reporting (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs
    $name    = trim(htmlspecialchars($_POST['name'] ?? ''));
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $gender  = $_POST['gender'] ?? '';
    $course  = htmlspecialchars($_POST['course'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    // Basic server-side validation
    if (empty($name) || empty($email) || empty($phone) || empty($gender)) {
        echo json_encode(['status' => 'error', 'message' => 'Required fields missing.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format.']);
        exit;
    }

    // In real app: Save to database here (MySQL, etc.)
    // For now, just return the data

    $response = [
        'status' => 'success',
        'data' => [
            'name'    => $name,
            'email'   => $email,
            'phone'   => $phone,
            'gender'  => $gender,
            'course'  => $course,
            'message' => $message
        ]
    ];

    echo json_encode($response);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>