<?php
header('Content-Type: application/json');

$host = 'localhost';
$db = 'CARD_OPENER';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Błąd połączenia z bazą danych']);
    exit;
}


$id = 1;

$sql = $conn->prepare("SELECT exp, balance FROM users WHERE id = ?");
$sql->bind_param("i", $id);
$sql->execute();
$result = $sql->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'exp' => (int)$row['exp'],
        'balance' => (int)$row['balance']
    ]);
} else {
    echo json_encode(['exp' => 0, 'balance' => 0]);
}

$conn->close();
?>
