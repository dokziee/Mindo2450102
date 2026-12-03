<?php
<<<<<<< HEAD

=======
>>>>>>> 6d2c11ec8715f3fb91b3fd990dce7c55d7693937
require_once "config.php";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
<<<<<<< HEAD
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $e) {
    die("Database connection failed.");
}

?>
=======
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed.");
}
>>>>>>> 6d2c11ec8715f3fb91b3fd990dce7c55d7693937
