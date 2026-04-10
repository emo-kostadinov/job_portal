<?php
include 'db.php';
session_start();
include 'header.php';

$query = "SELECT * FROM news ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<main style="max-width: 1000px; margin: 40px auto; padding: 20px;">
    <h1 style="text-align: center; color: #2c3e50;">Статии и Събития</h1>
    
    <div style="text-align: center; margin-bottom: 30px;">
        <button onclick="filterNews('all')" style="padding: 10px 20px; cursor:pointer; border:none; background:#3498db; color:white; border-radius:5px;">Всички</button>
        <button onclick="filterNews('article')" style="padding: 10px 20px; cursor:pointer; border:none; background:#95a5a6; color:white; border-radius:5px;">Статии</button>
        <button onclick="filterNews('event')" style="padding: 10px 20px; cursor:pointer; border:none; background:#95a5a6; color:white; border-radius:5px;">Обучения и Събития</button>
    </div>

    <div id="news-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="news-card" data-type="<?php echo $row['category']; ?>" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 5px solid <?php echo ($row['category'] == 'article') ? '#3498db' : '#e67e22'; ?>;">
                <span style="font-size: 0.8rem; color: #7f8c8d; text-transform: uppercase;">
                    <?php echo ($row['category'] == 'article') ? 'Статия' : 'Обучение/Събитие'; ?>
                </span>
                <h3 style="margin: 10px 0; color: #2c3e50;"><?php echo htmlspecialchars($row['title']); ?></h3>
                <p style="color: #555; font-size: 0.9rem; line-height: 1.5;">
                    <?php echo substr(htmlspecialchars($row['content']), 0, 150) . '...'; ?>
                </p>
                <div style="margin-top: 15px; font-size: 0.8rem; color: #bdc3c7;">
                    Публикувано на: <?php echo date('d.m.Y', strtotime($row['created_at'])); ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</main>

<script>
function filterNews(type) {
    const cards = document.querySelectorAll('.news-card');
    cards.forEach(card => {
        if (type === 'all' || card.getAttribute('data-type') === type) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

<?php include 'footer.php'; ?>