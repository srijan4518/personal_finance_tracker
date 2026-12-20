

<?php

require_once __DIR__ . "/../includes/auth.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    out([
        "success" => false,
        "message" => "POST method required."
    ], 405);
}


$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    out([
        "success" => false,
        "message" => "Invalid request data."
    ], 400);
}


$email = strtolower(trim($data["email"] ?? ""));
$password = $data["password"] ?? "";


if ($email === "" || $password === "") {
    out([
        "success" => false,
        "message" => "Please enter email and password."
    ], 422);
}


$stmt = $conn->prepare(
    "SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1"
);

if (!$stmt) {
    out([
        "success" => false,
        "message" => "Database query failed."
    ], 500);
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();


if (!$user || !password_verify($password, $user["password"])) {
    out([
        "success" => false,
        "message" => "Invalid email or password."
    ], 401);
}


session_regenerate_id(true);

$_SESSION["user_id"] = (int) $user["id"];
$_SESSION["user_name"] = $user["name"];
$_SESSION["user_email"] = $user["email"];


out([
    "success" => true,
    "message" => "Login successful.",
    "user" => [
        "id" => (int) $user["id"],
        "name" => $user["name"],
        "email" => $user["email"]
    ]
]);

?>
