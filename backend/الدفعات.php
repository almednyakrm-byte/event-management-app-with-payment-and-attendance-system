<?php
require_once 'db.php';

// Get user role and authentication status
$userRole = $_SESSION['userRole'];
$authenticated = $_SESSION['authenticated'];

// Check if user is authenticated
if (!$authenticated) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM دفعات');
    $stmt->execute();
    $dofaat = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($dofaat);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = ['name', 'description'];
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: ' . $field]);
            exit;
        }
        $data[$field] = trim($data[$field]);
    }

    // Insert new record
    $stmt = $pdo->prepare('INSERT INTO دفعات (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':description', $data['description']);
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['message' => 'Record created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create record']);
    }
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = ['id', 'name', 'description'];
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: ' . $field]);
            exit;
        }
        $data[$field] = trim($data[$field]);
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Update existing record
    $stmt = $pdo->prepare('UPDATE دفعات SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':description', $data['description']);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Record updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update record']);
    }
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Validate and sanitize input data
    $requiredFields = ['id'];
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: ' . $field]);
            exit;
        }
        $data[$field] = trim($data[$field]);
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Delete existing record
    $stmt = $pdo->prepare('DELETE FROM دفعات WHERE id = :id');
    $stmt->bindParam(':id', $data['id']);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Record deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete record']);
    }
    exit;
}