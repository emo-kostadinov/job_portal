<?php
include 'db.php';
session_start();
include 'header.php';

$sql = "SELECT * FROM jobs ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<main style="max-width: 1100px; margin: 40px auto; padding: 0 20px;">
    <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="color: #2c3e50; border-left: 5px solid #3498db; padding-left: 15px;">Всички Свободни Позиции</h1>
        
        <div style="background: #eee; padding: 5px; border-radius: 5px;">
            <button onclick="setView('list')" style="padding: 5px 15px; cursor:pointer; border:none; background:#3498db; color:white; border-radius:3px;">Списък</button>
            <button onclick="setView('grid')" style="padding: 5px 15px; cursor:pointer; border:none; background:#bdc3c7; color:white; border-radius:3px;">Мрежа</button>
        </div>
    </header>

    <div id="jobs-container" style="display: flex; flex-direction: column; gap: 20px;">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <article class="job-item" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); display: flex; justify-content: space-between; align-items: center; border: 1px solid #eee; transition: 0.3s;">
                    <div style="flex: 2;">
                        <h2 style="margin: 0 0 10px 0; font-size: 1.3rem; color: #2c3e50;"><?php echo htmlspecialchars($row['title']); ?></h2>
                        <p style="margin: 0; color: #7f8c8d;">
                            <strong><?php echo htmlspecialchars($row['company_name']); ?></strong> 
                            <span style="margin: 0 10px;">|</span> 
                            <i class="location-icon">📍</i> <?php echo htmlspecialchars($row['location']); ?>
                        </p>
                    </div>
                    <div style="flex: 1; text-align: right;">
                        <span style="display: block; color: #27ae60; font-weight: bold; margin-bottom: 10px;">
                            <?php echo !empty($row['salary']) ? htmlspecialchars($row['salary']) : 'По договаряне'; ?>
                        </span>
                        <a href="job-details.php?id=<?php echo $row['id']; ?>" class="btn-more" style="text-decoration: none; padding: 8px 20px; font-size: 0.9rem;">Детайли</a>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; color: #7f8c8d;">Няма намерени обяви.</p>
        <?php endif; ?>
    </div>
</main>

<script>

function setView(viewType) {
    const container = document.getElementById('jobs-container');
    const items = document.querySelectorAll('.job-item');
    const buttons = document.querySelectorAll('button');

    if (viewType === 'grid') {
        container.style.flexDirection = 'row';
        container.style.flexWrap = 'wrap';
        items.forEach(item => {
            item.style.width = 'calc(33.33% - 20px)';
            item.style.flexDirection = 'column';
            item.style.textAlign = 'center';
            item.querySelector('div:last-child').style.textAlign = 'center';
            item.querySelector('div:last-child').style.marginTop = '15px';
        });
    } else {
        container.style.flexDirection = 'column';
        items.forEach(item => {
            item.style.width = '100%';
            item.style.flexDirection = 'row';
            item.style.textAlign = 'left';
            item.querySelector('div:last-child').style.textAlign = 'right';
            item.querySelector('div:last-child').style.marginTop = '0';
        });
    }
}

document.querySelectorAll('.job-item').forEach(item => {
    item.addEventListener('mouseover', () => {
        item.style.borderColor = '#3498db';
        item.style.transform = 'scale(1.01)';
    });
    item.addEventListener('mouseout', () => {
        item.style.borderColor = '#eee';
        item.style.transform = 'scale(1)';
    });
});
</script>

<?php include 'footer.php'; ?>