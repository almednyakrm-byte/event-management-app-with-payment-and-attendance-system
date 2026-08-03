<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin' && $_GET['id']) {
    http_response_code(403);
    echo json_encode(array('error' => 'Forbidden'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate input data
if (!isset($input['name']) || !isset($input['email'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Sanitize input data
$input['name'] = htmlspecialchars($input['name']);
$input['email'] = htmlspecialchars($input['email']);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM المشاركين');
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($result);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('INSERT INTO المشاركين (name, email) VALUES (:name, :email)');
        $stmt->execute($input);
        http_response_code(201);
        echo json_encode(array('message' => 'Participant created successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('UPDATE المشاركين SET name = :name, email = :email WHERE id = :id');
        $stmt->execute(array_merge($input, array('id' => $_GET['id'])));
        http_response_code(200);
        echo json_encode(array('message' => 'Participant updated successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('DELETE FROM المشاركين WHERE id = :id');
        $stmt->execute(array('id' => $_GET['id']));
        http_response_code(200);
        echo json_encode(array('message' => 'Participant deleted successfully'));
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(array('error' => 'Internal Server Error'));
    }
}

// Set headers
header('Content-Type: application/json');