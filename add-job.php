<?php
include 'db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_POST['submit_job'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $company = mysqli_real_escape_string($conn, $_POST['company_name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);

    $sql = "INSERT INTO jobs (title, company_name, location, description, salary) 
            VALUES ('$title', '$company', '$location', '$description', '$salary')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Обявата е добавена успешно!'); window.location='index.php';</script>";
    }
}

include 'header.php';
?>

<main style="max-width: 600px; margin: 40px auto; padding: 30px; background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
    <h2>Добавяне на нова обява</h2>
    <form method="POST" id="jobForm">
        <input type="text" name="title" id="jobTitle" placeholder="Заглавие на позицията" required style="width:100%; padding:10px; margin:10px 0;">
        <input type="text" name="company_name" placeholder="Име на фирмата" required style="width:100%; padding:10px; margin:10px 0;">
        <input type="text" name="location" placeholder="Град" required style="width:100%; padding:10px; margin:10px 0;">
        <textarea name="description" placeholder="Описание на работата" rows="8" required style="width:100%; padding:10px; margin:10px 0;"></textarea>
        <input type="text" name="salary" placeholder="Заплата (напр. 2000 - 2500 лв.)" style="width:100%; padding:10px; margin:10px 0;">
        
        <button type="submit" name="submit_job" class="btn-more" style="width:100%; border:none; padding:15px; cursor:pointer;">Публикувай обявата</button>
    </form>
</main>

<script>
document.getElementById('jobForm').addEventListener('submit', function(e) {
    const title = document.getElementById('jobTitle').value;
    if (!confirm("Потвърждавате ли публикуването на обявата: " + title + "?")) {
        e.preventDefault();
    }
});
</script>

<?php include 'footer.php'; ?>