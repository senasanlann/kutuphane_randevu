<?php

$correct_username = "admin";
$correct_password = "admin123";

$entered_username = $_POST['username'] ?? '';
$entered_password = $_POST['password'] ?? '';

if ($entered_username === $correct_username && $entered_password === $correct_password) {
    header("Location: kayit.html?auth=ok");
    exit();

} else {
    header("Location: kayit.html?auth=fail");
    exit();
}
?>