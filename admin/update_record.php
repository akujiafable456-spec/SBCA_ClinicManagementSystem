<?php
session_start();

if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo 'Unauthorized';
    exit();
}

define('DB_CONNECT_NO_AUTO_PDO', true);
require_once __DIR__ . '/../config/db_connect.php';
$conn = get_mysqli_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo "No record ID provided.";
        exit;
    }

    $fields = [
        'name', 'age', 'sex', 'address', 'tel', 'date', 'grade', 'exam_age', 'weight', 'height', 'bp',
        'mental_status', 'skin', 'headhair', 'vision_left', 'vision_right', 'ears', 'nose', 'throat',
        'teeth', 'oral_hygiene', 'neck', 'thyroids', 'chestlungs', 'heart', 'abdomen',
        'allergies', 'lmp_female', 'measles', 'mumps', 'diptheria', 'whooping_cough', 'smallpox',
        'chickenpox', 'typhoid', 'blood_type', 'remarks', 'examiner'
    ];

    $updates = [];
    foreach ($fields as $field) {
        $value = isset($_POST[$field]) ? $conn->real_escape_string($_POST[$field]) : '';
        $updates[] = "$field = '$value'";
    }

    $updateStr = implode(", ", $updates);
    $sql = "UPDATE student_health_records SET $updateStr WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully.";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
