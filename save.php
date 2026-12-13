<?php
header("Content-Type: application/json; charset=utf-8");
require "db.php";

$name    = trim($_POST["full_name"] ?? "");
$birth   = $_POST["birth_date"] ?? "";
$phone   = trim($_POST["phone"] ?? "");
$email   = trim($_POST["email"] ?? "");
$address = trim($_POST["camping_address"] ?? "");

$errors = [];
if (!preg_match('/^[А-Яа-яЁё ]+$/u', $name)) $errors["full_name"] = "ФИО может содержать только кириллицу и пробелы";
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $birth)) $errors["birth_date"] = "Выберите дату рождения";
if (!preg_match('/^8 \d{3} \d{3} \d{2} \d{2}$/', $phone)) $errors["phone"] = "Формат телефона: 8 986 543 21 00";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors["email"] = "Неверный формат email";
if ($address === "") $errors["camping_address"] = "Выберите кемпинг";

if ($errors) {
    echo json_encode(["ok" => false, "errors" => $errors], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo->prepare("INSERT INTO bookings (full_name, birth_date, phone, email, camping_address) VALUES (?, ?, ?, ?, ?)")
        ->execute([$name, $birth, $phone, $email, $address]);
    echo json_encode(["ok" => true, "id" => $pdo->lastInsertId()]);
} catch (Exception $e) {
    echo json_encode(["ok" => false, "errors" => ["camping_address" => "Ошибка базы данных"]], JSON_UNESCAPED_UNICODE);
}
