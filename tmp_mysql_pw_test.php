<?php
$pwds = ['', 'root', '1234', 'password', 'xampp', 'admin'];
foreach ($pwds as $pw) {
    try {
        new PDO('mysql:host=127.0.0.1;port=3306;dbname=blog;charset=utf8mb4', 'root', $pw);
        echo 'OK:'.$pw;
        exit;
    } catch (Throwable $e) {
        // continue
    }
}
echo 'FAIL';
