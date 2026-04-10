<?php
include 'db.php';
session_start();

if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$job_id = mysqli_real_escape_string($conn, $_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM jobs WHERE id = '$job_id'");
$job = mysqli_fetch_assoc($result);

include 'header.php';
?>

<main style="max-width: 800px; margin: 40px auto; padding: 40px; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
    <h1 id="jobHead"><?php echo htmlspecialchars($job['title']); ?></h1>
    <p><strong>Компания:</strong> <?php echo htmlspecialchars($job['company_name']); ?></p>
    <div style="line-height: 1.8; margin: 20px 0;"><?php echo nl2br(htmlspecialchars($job['description'])); ?></div>
    
    <div style="margin-top: 30px; display: flex; gap: 10px;">
        <a href="apply.php?id=<?php echo $job['id']; ?>" class="btn-more" style="text-decoration:none; padding:12px 30px;">Кандидатствай</a>
        <button onclick="copyToClipboard()" class="btn-more" style="background:#95a5a6; border:none; cursor:pointer; padding:12px 20px;">Сподели линк</button>
    </div>
</main>

<script>
function copyToClipboard() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(function() {
        alert("Линкът към обявата е копиран!");
    }, function() {
        alert("Грешка при копирането.");
    });
}
</script>

<?php include 'footer.php'; ?>