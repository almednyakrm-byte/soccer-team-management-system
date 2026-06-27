<?php
// Import database connection file
require_once 'db.php';

// Initialize database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Connection failed: ' . $e->getMessage()]);
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Process GET request
if ($method === 'GET') {
    // Validate and sanitize input
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    
    // SQL query structure: Select all or by id
    if ($id) {
        $stmt = $pdo->prepare('SELECT * FROM لاعبون WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $players = $stmt->fetch();
    } else {
        $stmt = $pdo->prepare('SELECT * FROM لاعبون');
        $stmt->execute();
        $players = $stmt->fetchAll();
    }
    
    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($players);
}

// Process POST request
elseif ($method === 'POST') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden access']);
        exit;
    }
    
    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    $team = filter_var($data['team'] ?? null, FILTER_SANITIZE_STRING);
    
    // Check for required fields
    if (!$name || !$team) {
        http_response_code(400);
        echo json_encode(['error' => 'Name and team are required']);
        exit;
    }
    
    // SQL query structure: Insert new player
    $stmt = $pdo->prepare('INSERT INTO لاعبون (name, team) VALUES (:name, :team)');
    $stmt->execute([':name' => $name, ':team' => $team]);
    
    // Output processing
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Player created successfully']);
}

// Process PUT request
elseif ($method === 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden access']);
        exit;
    }
    
    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    $team = filter_var($data['team'] ?? null, FILTER_SANITIZE_STRING);
    
    // Check for required fields
    if (!$id || !$name || !$team) {
        http_response_code(400);
        echo json_encode(['error' => 'Id, name, and team are required']);
        exit;
    }
    
    // SQL query structure: Update existing player
    $stmt = $pdo->prepare('UPDATE لاعبون SET name = :name, team = :team WHERE id = :id');
    $stmt->execute([':id' => $id, ':name' => $name, ':team' => $team]);
    
    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Player updated successfully']);
}

// Process DELETE request
elseif ($method === 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden access']);
        exit;
    }
    
    // Read input data
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check for required fields
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Id is required']);
        exit;
    }
    
    // SQL query structure: Delete player
    $stmt = $pdo->prepare('DELETE FROM لاعبون WHERE id = :id');
    $stmt->execute([':id' => $id]);
    
    // Output processing
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Player deleted successfully']);
}

// Handle invalid request methods
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}