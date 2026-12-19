<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

define('DB_CONNECT_NO_AUTO_PDO', true);
require_once __DIR__ . '/../config/db_connect.php';
$conn = get_mysqli_connection();

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'No ID provided']);
    exit;
}

$id = intval($_GET['id']); // Ensure the ID is an integer

$sql = "SELECT * FROM dental_records WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    // Optional: decode tooth_chart if it's stored as JSON in DB
    if (!empty($row['tooth_chart']) && is_string($row['tooth_chart'])) {
        $row['tooth_chart'] = $row['tooth_chart']; // raw JSON string
    }

    echo json_encode($row);
} else {
    echo json_encode(['error' => 'Record not found']);
}

$stmt->close();
$conn->close();
?>
