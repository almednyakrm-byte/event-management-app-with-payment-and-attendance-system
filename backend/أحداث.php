<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST
$inputData = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Handle GET request
if (isset($_GET['action']) && $_GET['action'] == 'get') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get all events
    $stmt = $pdo->prepare('SELECT * FROM events');
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return events in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($events);
} elseif (isset($_GET['action']) && $_GET['action'] == 'getById') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get event by ID
    $eventId = $_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM events WHERE id = :id');
    $stmt->bindParam(':id', $eventId);
    $stmt->execute();
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    // Return event in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($event);
} elseif (isset($_GET['action']) && $_GET['action'] == 'getByDate') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get events by date
    $date = $_GET['date'];
    $stmt = $pdo->prepare('SELECT * FROM events WHERE date = :date');
    $stmt->bindParam(':date', $date);
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return events in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($events);
} elseif (isset($_GET['action']) && $_GET['action'] == 'getByCategory') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get events by category
    $category = $_GET['category'];
    $stmt = $pdo->prepare('SELECT * FROM events WHERE category = :category');
    $stmt->bindParam(':category', $category);
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return events in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($events);
}

// Handle POST request
if (isset($_GET['action']) && $_GET['action'] == 'create') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['title']) || !isset($inputData['date']) || !isset($inputData['category'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $title = filter_var($inputData['title'], FILTER_SANITIZE_STRING);
    $date = filter_var($inputData['date'], FILTER_SANITIZE_STRING);
    $category = filter_var($inputData['category'], FILTER_SANITIZE_STRING);

    // Insert event into database
    $stmt = $pdo->prepare('INSERT INTO events (title, date, category, created_by) VALUES (:title, :date, :category, :created_by)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':created_by', $userID);
    $stmt->execute();

    // Return success message
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Event created successfully']);
}

// Handle PUT request
if (isset($_GET['action']) && $_GET['action'] == 'update') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['title']) || !isset($inputData['date']) || !isset($inputData['category'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $eventId = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);
    $title = filter_var($inputData['title'], FILTER_SANITIZE_STRING);
    $date = filter_var($inputData['date'], FILTER_SANITIZE_STRING);
    $category = filter_var($inputData['category'], FILTER_SANITIZE_STRING);

    // Update event in database
    $stmt = $pdo->prepare('UPDATE events SET title = :title, date = :date, category = :category, updated_by = :updated_by WHERE id = :id');
    $stmt->bindParam(':id', $eventId);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':updated_by', $userID);
    $stmt->execute();

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Event updated successfully']);
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    // Validate user role
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Sanitize input data
    $eventId = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);

    // Delete event from database
    $stmt = $pdo->prepare('DELETE FROM events WHERE id = :id');
    $stmt->bindParam(':id', $eventId);
    $stmt->execute();

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Event deleted successfully']);
}