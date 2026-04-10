<?php
include 'db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php"); exit();
}

if (isset($_POST['submit_news'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $category = $_POST['category'];

    $sql = "INSERT INTO news (title, content, category) VALUES ('$title', '$content', '$category')";
    if (mysqli_query($conn, $sql)) {
        header("Location: articles.php");
    }
}

include 'header.php';
?>

<main style="max-width: 600px; margin: 40px auto; padding: 30px; background: white; border-radius: 10px;">
    <h2>Добави Статия или Събитие</h2>
    <form method="POST">
        <label>Заглавие:</label>
        <input type="text" name="title" required style="width:100%; padding:10px; margin:10px 0;">
        
        <label>Тип:</label>
        <select name="category" style="width:100%; padding:10px; margin:10px 0;">
            <option value="article">Статия</option>
            <option value="event">Обучение / Събитие</option>
        </select>
        
        <label>Съдържание:</label>
        <textarea name="content" rows="10" required style="width:100%; padding:10px; margin:10px 0;"></textarea>
        
        <button type="submit" name="submit_news" class="btn-more" style="width:100%; border:none; padding:15px; cursor:pointer;">Публикувай</button>
    </form>
</main>

<?php include 'footer.php'; ?>