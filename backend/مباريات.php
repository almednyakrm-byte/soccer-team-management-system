<?php
require_once 'db.php';

// Get user role from session
$userRole = $_SESSION['userRole'];

// Check if user is logged in
if (!isset($_SESSION['loggedIn'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    $id = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if user is admin for edit/deletion
    if ($userRole !== 'admin' && ($inputData['action'] ?? null === 'edit' || $inputData['action'] ?? null === 'delete')) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Select query
    $stmt = $pdo->prepare('SELECT * FROM مباريات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $result = $stmt->fetch();

    // Return response
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $name = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    $date = filter_var($inputData['date'] ?? null, FILTER_SANITIZE_STRING);
    $time = filter_var($inputData['time'] ?? null, FILTER_SANITIZE_STRING);
    $team1 = filter_var($inputData['team1'] ?? null, FILTER_SANITIZE_STRING);
    $team2 = filter_var($inputData['team2'] ?? null, FILTER_SANITIZE_STRING);
    $score1 = filter_var($inputData['score1'] ?? null, FILTER_SANITIZE_STRING);
    $score2 = filter_var($inputData['score2'] ?? null, FILTER_SANITIZE_STRING);

    // Check if user is admin for edit/deletion
    if ($userRole !== 'admin' && ($inputData['action'] ?? null === 'edit' || $inputData['action'] ?? null === 'delete')) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Insert query
    $stmt = $pdo->prepare('INSERT INTO مباريات (name, date, time, team1, team2, score1, score2) VALUES (:name, :date, :time, :team1, :team2, :score1, :score2)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':time', $time);
    $stmt->bindParam(':team1', $team1);
    $stmt->bindParam(':team2', $team2);
    $stmt->bindParam(':score1', $score1);
    $stmt->bindParam(':score2', $score2);
    $stmt->execute();

    // Return response
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Created successfully']);
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate and sanitize input
    $id = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($inputData['name'] ?? null, FILTER_SANITIZE_STRING);
    $date = filter_var($inputData['date'] ?? null, FILTER_SANITIZE_STRING);
    $time = filter_var($inputData['time'] ?? null, FILTER_SANITIZE_STRING);
    $team1 = filter_var($inputData['team1'] ?? null, FILTER_SANITIZE_STRING);
    $team2 = filter_var($inputData['team2'] ?? null, FILTER_SANITIZE_STRING);
    $score1 = filter_var($inputData['score1'] ?? null, FILTER_SANITIZE_STRING);
    $score2 = filter_var($inputData['score2'] ?? null, FILTER_SANITIZE_STRING);

    // Check if user is admin for edit/deletion
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Update query
    $stmt = $pdo->prepare('UPDATE مباريات SET name = :name, date = :date, time = :time, team1 = :team1, team2 = :team2, score1 = :score1, score2 = :score2 WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':time', $time);
    $stmt->bindParam(':team1', $team1);
    $stmt->bindParam(':team2', $team2);
    $stmt->bindParam(':score1', $score1);
    $stmt->bindParam(':score2', $score2);
    $stmt->execute();

    // Return response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Updated successfully']);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate and sanitize input
    $id = filter_var($inputData['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if user is admin for edit/deletion
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Delete query
    $stmt = $pdo->prepare('DELETE FROM مباريات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return response
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Deleted successfully']);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
}