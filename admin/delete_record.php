<?php
session_start();

if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo 'Unauthorized';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    define('DB_CONNECT_NO_AUTO_PDO', true);
    require_once __DIR__ . '/../config/db_connect.php';
    $conn = get_mysqli_connection();

    // Securely get the ID
    $id = intval($_POST['id']);

    // Use prepared statements to protect against SQL injection
    $sql = "DELETE FROM student_health_records WHERE id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        // Bind the ID parameter to the prepared statement
        $stmt->bind_param("i", $id);  // 'i' indicates the ID is an integer
        
        // Execute the query
        if ($stmt->execute()) {
            echo "Record deleted successfully.";
        } else {
            echo "Error deleting record: " . $stmt->error;
        }
        
        // Close the statement
        $stmt->close();
    } else {
        echo "Error preparing the SQL statement: " . $conn->error;
    }

    // Close the connection
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
