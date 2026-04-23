<?php
include_once 'db.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->email) && !empty($data->password)) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$data->email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($data->password, $user['password'])) {
        unset($user['password']); // Nu trimitem parola înapoi
        echo json_encode(["success" => true, "user" => $user]);
    } else {
        echo json_encode(["success" => false, "message" => "Email sau parolă incorectă!"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Date incomplete!"]);
}
?>
