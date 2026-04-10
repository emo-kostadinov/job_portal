<?php
include 'db.php';
session_start();

// Само логнати потребители могат да кандидатстват
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$job_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;
$message = "";
$error = "";

if (isset($_POST['submit_apply'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO applications (job_id, user_id, full_name, phone, experience) 
              VALUES ('$job_id', '$user_id', '$full_name', '$phone', '$experience')";

    if (mysqli_query($conn, $query)) {
        $message = "Кандидатурата ви беше изпратена успешно!";
    } else {
        $error = "Възникна грешка. Моля, опитайте пак.";
    }
}

include 'header.php';
?>

<main>
    <div class="card" style="max-width: 600px; margin: 40px auto; padding: 30px;">
        <h2>Кандидатстване за позицията</h2>
        
        <?php if($message): ?>
            <p style="color: #27ae60; background: #eafaf1; padding: 15px; border-radius: 5px;"><?php echo $message; ?> <a href="index.php">Към началото</a></p>
        <?php else: ?>
            <form method="POST">
                <label>Три имена:</label>
                <input type="text" name="full_name" required style="width:100%; padding:10px; margin:10px 0; border:1px solid #ddd; border-radius:4px;">
                
                <label>Телефон за връзка:</label>
                <input type="text" name="phone" required style="width:100%; padding:10px; margin:10px 0; border:1px solid #ddd; border-radius:4px;">
                
                <label>Образование и Опит:</label>
                <textarea name="experience" rows="6" required style="width:100%; padding:10px; margin:10px 0; border:1px solid #ddd; border-radius:4px;" placeholder="Разкажете накратко за себе си..."></textarea>
                
                <button type="submit" name="submit_apply" class="btn-more" style="width:100%; border:none; padding:12px; cursor:pointer;">Изпрати кандидатура</button>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>