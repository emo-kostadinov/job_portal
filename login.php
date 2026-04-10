<?php
include 'db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $identifier = mysqli_real_escape_string($conn, trim($_POST['identifier']));
    $password = $_POST['password'];

    // 1. Проверка за празни полета
    if (empty($identifier) || empty($password)) {
        $error = "Моля, попълнете всички полета!";
    } 
    else {
        // 2. Търсене в базата данни (проверяваме и username, и email)
        $sql = "SELECT * FROM users WHERE username='$identifier' OR email='$identifier'";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            
            // 3. Проверка на хешираната парола
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['username'] = $user['username'];
                header("Location: index.php");
                exit();
            } else {
                $error = "Грешно потребителско име/имейл или парола!";
            }
        } else {
            // За сигурност показваме същото съобщение, за да не знае хакерът дали името съществува
            $error = "Грешно потребителско име/имейл или парола!";
        }
    }
}
include 'header.php';
?>

<main>
    <div class="card" style="max-width: 400px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; margin-bottom: 20px;">Вход</h2>
        
        <?php if($error != ""): ?>
            <p style="color: #e74c3c; background: #fdeaea; padding: 10px; border-radius: 5px; text-align: center;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label>Потребителско име или Имейл:</label>
            <input type="text" name="identifier" required style="width:100%; padding:10px; margin:10px 0; border: 1px solid #ddd; border-radius: 4px;" 
                   placeholder="Име или имейл" value="<?php echo isset($identifier) ? htmlspecialchars($identifier) : ''; ?>">
            
            <label>Парола:</label>
            <input type="password" name="password" required style="width:100%; padding:10px; margin:10px 0; border: 1px solid #ddd; border-radius: 4px;" placeholder="Вашата парола">
            
            <button type="submit" name="login" class="btn-more" style="width:100%; cursor: pointer; border: none; font-size: 16px;">Влез</button>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>