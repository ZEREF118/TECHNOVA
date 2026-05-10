<?php
try {
    $dsn = 'mysql:host=127.0.0.1;port=3306;dbname=blog;charset=utf8mb4';
    new PDO($dsn, 'root', '');
    echo 'OK';
} catch (Throwable $e) {
    echo $e->getMessage();
}
