
<?php
header("Content-Type: application/json");

require_once "../db.php";

$authHeader = $_SERVER["HTTP_AUTHORIZATION"] ?? "";

if (function_exists("getallheaders")) {
    foreach (getallheaders() as $name => $value) {
        if (strcasecmp($name, "Authorization") === 0) {
            $authHeader = $value;
            break;
        }
    }
}

if (!preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
    http_response_code(401);
    echo json_encode(["error" => "API key required"]);
    exit;
}

$apiKey = trim($matches[1]);

$stmt = $conn->prepare(
    "SELECT api_key FROM api_keys
     WHERE api_key = ? AND revoked_at IS NULL"
);

$stmt->execute([$apiKey]);

if (!$stmt->fetch()) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid API key"]);
    exit;
}
?>
