<?php
include 'db.php';
session_start();

// ПРОВЕРКА ЗА ДОСТЪП: Само за администратори
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'header.php';
?>

<style>
    .admin-container {
        max-width: 1000px;
        margin: 50px auto;
        padding: 0 20px;
    }
    .admin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    .admin-card {
        background: white;
        padding: 40px 20px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border: 1px solid #eee;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .admin-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        border-color: #3498db;
    }
    .admin-card i {
        font-size: 3.5rem;
        margin-bottom: 20px;
        display: block;
    }
    .card-title {
        font-size: 1.4rem;
        color: #2c3e50;
        margin-bottom: 10px;
        font-weight: bold;
    }
    .card-desc {
        color: #7f8c8d;
        font-size: 0.95rem;
        line-height: 1.5;
    }
    .stats-badge {
        display: inline-block;
        margin-top: 15px;
        padding: 5px 15px;
        background: #f0f2f5;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
        color: #34495e;
    }
</style>

<div class="admin-container">
    <div style="text-align: center; margin-bottom: 40px;">
        <h1 style="color: #2c3e50;">Административен Панел</h1>
        <p style="color: #7f8c8d;">Добре дошли, <?php echo htmlspecialchars($_SESSION['username']); ?>! Изберете действие от менюто по-долу.</p>
    </div>

    <div class="admin-grid">
        <a href="add-job.php" class="admin-card">
            <i class="fas fa-plus-circle" style="color: #3498db;"></i>
            <div class="card-title">Нова Обява</div>
            <div class="card-desc">Публикувайте нова позиция за работа в платформата.</div>
            <div class="stats-badge">Управление на работни места</div>
        </a>

        <a href="view-applications.php" class="admin-card">
            <i class="fas fa-users-cog" style="color: #e67e22;"></i>
            <div class="card-title">Кандидатури</div>
            <div class="card-desc">Прегледайте всички получени CV-та и информация от кандидати.</div>
            <div class="stats-badge">Преглед на кандидати</div>
        </a>

        <a href="add-news.php" class="admin-card">
            <i class="fas fa-edit" style="color: #27ae60;"></i>
            <div class="card-title">Статии и Обучения</div>
            <div class="card-desc">Добавяйте новини, полезни статии или предстоящи обучения.</div>
            <div class="stats-badge">Блог & Събития</div>
        </a>
    </div>

    <div style="margin-top: 50px; text-align: center;">
        <a href="index.php" style="color: #3498db; text-decoration: none; font-weight: bold;">
            <i class="fas fa-arrow-left"></i> Обратно към сайта
        </a>
    </div>
</div>

<script>
    // JS Ефект за плавно появяване на картите една по една
    document.addEventListener("DOMContentLoaded", function() {
        const cards = document.querySelectorAll('.admin-card');
        cards.forEach((card, index) => {
            card.style.opacity = "0";
            card.style.transform = "translateY(20px)";
            card.style.transition = "all 0.5s ease " + (index * 0.15) + "s";
            
            setTimeout(() => {
                card.style.opacity = "1";
                card.style.transform = "translateY(0)";
            }, 100);
        });
    });
</script>

<?php include 'footer.php'; ?>