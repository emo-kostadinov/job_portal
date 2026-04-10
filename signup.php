<?php
include 'db.php';
session_start();

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', 'user')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: login.php");
    }
}

include 'header.php';
?>

<main style="max-width: 400px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: #2c3e50;">Регистрация</h2>
    <form method="POST" id="signupForm">
        <label>Потребителско име:</label>
        <input type="text" name="username" required style="width:100%; padding:10px; margin:10px 0; border:1px solid #ddd;">
        
        <label>Имейл:</label>
        <input type="email" name="email" required style="width:100%; padding:10px; margin:10px 0; border:1px solid #ddd;">
        
        <label>Парола:</label>
        <input type="password" name="password" id="pass" required style="width:100%; padding:10px; margin:10px 0; border:1px solid #ddd;">
        
        <label>Потвърди парола:</label>
        <input type="password" name="confirm_password" id="confirm_pass" required style="width:100%; padding:10px; margin:10px 0; border:1px solid #ddd;">
        
        <button type="submit" name="register" class="btn-more" style="width:100%; border:none; padding:12px; cursor:pointer;">Създай профил</button>
    </form>
</main>

<script>
document.getElementById('signupForm').addEventListener('submit', function(e) {
    const pass = document.getElementById('pass').value;
    const confirmPass = document.getElementById('confirm_pass').value;

    if (pass.length < 6) {
        e.preventDefault();
        alert("Паролата трябва да бъде поне 6 символа!");
    } else if (pass !== confirmPass) {
        e.preventDefault();
        alert("Паролите не съвпадат!");
    }
});
</script>

<?php include 'footer.php'; ?>