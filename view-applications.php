<?php
include 'db.php';
session_start();

// Проверка дали потребителят е админ
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Логика за изтриване на кандидатура (ако е необходимо)
if (isset($_GET['delete_id'])) {
    $del_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM applications WHERE id = '$del_id'");
    header("Location: view-applications.php");
}

// Извличане на кандидатурите със свързана информация за обявата и потребителя
$sql = "SELECT a.*, j.title AS job_title, u.username 
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        JOIN users u ON a.user_id = u.id
        ORDER BY a.applied_at DESC";

$result = mysqli_query($conn, $sql);

include 'header.php';
?>

<main style="max-width: 1100px; margin: 40px auto; padding: 0 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="color: #2c3e50;"><i class="fas fa-file-invoice" style="color: #3498db;"></i> Списък с кандидатури</h1>
        <span style="background: #3498db; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
            Общо: <?php echo mysqli_num_rows($result); ?>
        </span>
    </div>

    <div style="background: white; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
            <thead>
                <tr style="background-color: #f8f9fa; border-bottom: 2px solid #eee; text-align: left;">
                    <th style="padding: 15px;">Потребител</th>
                    <th style="padding: 15px;">Обява</th>
                    <th style="padding: 15px;">Име на кандидат</th>
                    <th style="padding: 15px;">Телефон</th>
                    <th style="padding: 15px;">Дата</th>
                    <th style="padding: 15px; text-align: center;">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="app-row" style="border-bottom: 1px solid #eee; transition: 0.3s;">
                            <td style="padding: 15px;"><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                            <td style="padding: 15px; color: #3498db;"><?php echo htmlspecialchars($row['job_title']); ?></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td style="padding: 15px; font-size: 0.85rem; color: #7f8c8d;">
                                <?php echo date('d.m.Y H:i', strtotime($row['applied_at'])); ?>
                            </td>
                            <td style="padding: 15px; text-align: center;">
                                <button onclick="showDetails('<?php echo addslashes(htmlspecialchars($row['experience'])); ?>')" 
                                        style="background: #27ae60; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-right: 5px;">
                                    <i class="fas fa-eye"></i> Опит
                                </button>
                                <a href="view-applications.php?delete_id=<?php echo $row['id']; ?>" 
                                   onclick="return confirmDelete()"
                                   style="background: #e74c3c; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none;">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="padding: 30px; text-align: center; color: #7f8c8d;">Все още няма получени кандидатури.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
// Функция за показване на опита (Modal симулация с alert за простота)
function showDetails(text) {
    alert("Професионален опит на кандидата:\n\n" + text);
}

// Потвърждение при изтриване
function confirmDelete() {
    return confirm("Сигурни ли сте, че искате да премахнете тази кандидатура?");
}

// Hover ефект с JS
const rows = document.querySelectorAll('.app-row');
rows.forEach(row => {
    row.addEventListener('mouseenter', () => row.style.backgroundColor = '#f1f8ff');
    row.addEventListener('mouseleave', () => row.style.backgroundColor = 'transparent');
});
</script>

<?php include 'footer.php'; ?>