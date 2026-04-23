<?php
include_once 'db.php';

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->name) && !empty($data->email) && !empty($data->password)) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$data->email]);
    
    if($stmt->rowCount() > 0) {
        echo json_encode(["success" => false, "message" => "Email-ul deja există!"]);
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $hashed_password = password_hash($data->password, PASSWORD_DEFAULT);
        
        if($stmt->execute([$data->name, $data->email, $hashed_password])) {
            echo json_encode(["success" => true, "message" => "Utilizator înregistrat!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Eroare la înregistrare!"]);
        }
    }
} else {
    echo json_encode(["success" => false, "message" => "Date incomplete!"]);
}
?>
