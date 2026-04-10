<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobPortal - Дипломен проект</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --dark-bg: #2c3e50;
            --admin-color: #e67e22;
            --text-light: #ecf0f1;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            color: #333;
        }

        /* Навигация */
        header {
            background-color: var(--dark-bg);
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        .logo a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 1.8rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo span {
            color: var(--primary-color);
        }

        .nav-menu {
            list-style: none;
            display: flex;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        .nav-menu li {
            margin-left: 15px;
        }

        .nav-menu a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .nav-menu a:hover {
            background-color: rgba(255,255,255,0.1);
            color: var(--primary-color);
        }

        /* Специални бутони */
        .admin-link {
            background-color: var(--admin-color) !important;
            color: white !important;
            font-weight: bold !important;
        }

        .admin-link:hover {
            background-color: #d35400 !important;
        }

        .user-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-left: 15px;
            margin-left: 15px;
            border-left: 1px solid #444;
            color: #f1c40f;
            font-size: 0.9rem;
        }

        .logout-icon {
            color: #e74c3c;
            margin-left: 10px;
            transition: 0.3s;
        }

        .logout-icon:hover {
            color: #c0392b;
            transform: scale(1.2);
        }

        /* Мобилна адаптивност (Basic) */
        @media (max-width: 900px) {
            .nav-menu {
                display: none; /* За дипломен проект това е достатъчно, ако не се изисква сложен бургер */
            }
        }
    </style>
</head>
<body>

<header>
    <div class="nav-container">
        <div class="logo">
            <a href="index.php">
                <i class="fas fa-briefcase"></i> Job<span>Portal</span>
            </a>
        </div>

        <nav>
            <ul class="nav-menu">
                <li><a href="index.php">Начало</a></li>
                <li><a href="about.php">За нас</a></li>
                <li><a href="jobs.php">Обяви</a></li>
                <li><a href="articles.php">Статии & Събития</a></li>
                <li><a href="contact.php">Контакти</a></li>

                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <li><a href="admin-panel.php" class="admin-link"><i class="fas fa-user-shield"></i> Админ Панел</a></li>
                    <?php endif; ?>

                    <div class="user-badge">
                        <i class="fas fa-user-circle"></i>
                        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="logout.php" class="logout-icon" title="Изход">
                            <i class="fas fa-power-off"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <li><a href="login.php">Вход</a></li>
                    <li><a href="signup.php" style="background-color: var(--secondary-color); color: white;">Регистрация</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>