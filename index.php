<?php
include 'db.php';
session_start();
include 'header.php';
?>

<main>
    <section class="hero" style="text-align: center; padding: 60px 20px; background: linear-gradient(135deg, #2c3e50, #34495e); color: white;">
        <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Намери мечтаната работа днес</h1>
        <p style="font-size: 1.2rem; opacity: 0.9;">Хиляди възможности за твоята кариера на едно място</p>
    </section>

    <section class="container" style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
        <h2 style="margin-bottom: 30px; color: #2c3e50; border-left: 5px solid #3498db; padding-left: 15px;">Последни обяви</h2>

        <div class="job-listings">
            <?php
            // Извличаме всички обяви, подредени по най-новите (от най-голямото ID към най-малкото)
            $sql = "SELECT * FROM jobs ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="job-card" style="background: white; padding: 25px; margin-bottom: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; border: 1px solid #eee;">
                        <div>
                            <h3 style="margin: 0 0 10px 0; color: #2c3e50; font-size: 1.4rem;"><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p style="margin: 5px 0; color: #7f8c8d;">
                                <strong>Компания:</strong> <?php echo htmlspecialchars($row['company_name']); ?> | 
                                <strong>Град:</strong> <?php echo htmlspecialchars($row['location']); ?>
                            </p>
                            <?php if(!empty($row['salary'])): ?>
                                <p style="margin: 5px 0; color: #27ae60; font-weight: bold;">Заплата: <?php echo htmlspecialchars($row['salary']); ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <div>
                            <a href="job-details.php?id=<?php echo $row['id']; ?>" class="btn-more" style="text-decoration: none; background: #3498db; color: white; padding: 12px 25px; border-radius: 5px; font-weight: bold; transition: 0.3s;">
                                Виж детайли
                            </a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='text-align: center; color: #7f8c8d; font-size: 1.1rem;'>В момента няма активни обяви. Проверете по-късно!</p>";
            }
            ?>
        </div>
    </section>
</main>

<style>
    /* Малък ефект при посочване на бутона */
    .btn-more:hover {
        background: #2980b9 !important;
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
    }
    .job-card:hover {
        border-color: #3498db !important;
        transform: translateY(-2px);
        transition: 0.3s;
    }
</style>

<?php include 'footer.php'; ?>