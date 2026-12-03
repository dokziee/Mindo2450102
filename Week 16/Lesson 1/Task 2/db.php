
<?php

$conn = new PDO(
    "mysql:host=localhost;dbname=wst_demo;charset=utf8mb4",
    "root",
    ""
);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

?>
