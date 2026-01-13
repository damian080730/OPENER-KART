<?php

header('Content-Type: application/json');

$host = 'localhost';
$db = 'CARD_OPENER';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Błąd połączenia: ' . $conn->connect_error]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $amount = isset($_POST['amount']) ? intval($_POST['amount']) : 0;
    $userId = 1;


    $check = $conn->prepare("SELECT balance FROM users WHERE id = ?");
    $check->bind_param("i", $userId);
    $check->execute();
    $res = $check->get_result();
    $row = $res->fetch_assoc();

    if ($row && $row['balance'] >= $amount) {

        $update = $conn->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
        $update->bind_param("ii", $amount, $userId);
        
        if ($update->execute()) {
            echo json_encode(['success' => true, 'new_balance' => ($row['balance'] - $amount)]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Błąd zapytania UPDATE']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Masz za mało pieniędzy!']);
    }
}
$conn->close();
?>