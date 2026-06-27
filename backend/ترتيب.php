<?php

require_once 'db.php';

// Get user role and authentication status
$userRole = $_SESSION['userRole'];
$isAuthenticated = $_SESSION['isAuthenticated'];

// Check if user is authenticated
if (!$isAuthenticated) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin for edit/deletion operations
$isAdmin = $userRole === 'admin';

// Get input data from JSON or POST request
$inputData = json_decode(file_get_contents('php://input'), true);
if (!$inputData) {
    $inputData = $_POST;
}

// Validate input data
if (!isset($inputData['id']) && !isset($inputData['name']) && !isset($inputData['description'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Sanitize input data
$inputData['id'] = (int) $inputData['id'];
$inputData['name'] = trim($inputData['name']);
$inputData['description'] = trim($inputData['description']);

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] === 'get') {
    // Get all records
    $stmt = $pdo->prepare('SELECT * FROM ترتيب');
    $stmt->execute();
    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($records);
    exit;
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] === 'create') {
    // Insert new record
    $stmt = $pdo->prepare('INSERT INTO ترتيب (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':description', $inputData['description']);
    if ($isAdmin) {
        $stmt->execute();
        http_response_code(201);
        echo json_encode(array('message' => 'Record created successfully'));
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
    exit;
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] === 'update') {
    // Update existing record
    $stmt = $pdo->prepare('UPDATE ترتيب SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':description', $inputData['description']);
    $stmt->bindParam(':id', $inputData['id']);
    if ($isAdmin) {
        $stmt->execute();
        http_response_code(200);
        echo json_encode(array('message' => 'Record updated successfully'));
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
    exit;
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    // Delete existing record
    $stmt = $pdo->prepare('DELETE FROM ترتيب WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    if ($isAdmin) {
        $stmt->execute();
        http_response_code(200);
        echo json_encode(array('message' => 'Record deleted successfully'));
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
    exit;
}

http_response_code(404);
echo json_encode(array('error' => 'Not found'));
exit;