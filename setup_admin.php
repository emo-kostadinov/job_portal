<?php
include 'db.php';

$username = 'admin';
$email = 'admin@mail.bg';
$password = '123456';
$role = 'admin';

// Hash чрез PHP, защото има проблем с нормалната hash функция
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', '$role')";

if (mysqli_query($conn, $sql)) {
    echo "Администраторът е създаден успешно със сигурна парола!";
} else {
    echo "Грешка: " . mysqli_error($conn);
}
?>