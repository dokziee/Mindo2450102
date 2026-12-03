<?php
$secret = "mysecret123";

if (!isset($_GET['key']) || $_GET['key'] !== $secret) {
    http_response_code(404);
    exit("404 Not Found");
}

echo "<h2>Server Diagnostic</h2>";

echo "1. PHP Version: " . PHP_VERSION . "<br>";
echo "2. Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "3. Server Name: " . $_SERVER['SERVER_NAME'] . "<br>";
echo "4. Server Port: " . $_SERVER['SERVER_PORT'] . "<br>";
echo "5. Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "6. Request Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";
echo "7. Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "8. PHP SAPI: " . PHP_SAPI . "<br>";
echo "9. Loaded php.ini: " . php_ini_loaded_file() . "<br>";
echo "10. post_max_size: " . ini_get('post_max_size') . "<br>";
echo "11. upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
?>
