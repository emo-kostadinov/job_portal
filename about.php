<?php
include 'db.php';
session_start();
include 'header.php';
?>

<main style="max-width: 1000px; margin: 40px auto; padding: 0 20px; line-height: 1.6;">
    <section style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 30px;">
        <h1 style="color: #2c3e50; border-bottom: 3px solid #3498db; display: inline-block; padding-bottom: 10px;">За нашия проект</h1>
        <p style="margin-top: 20px; font-size: 1.1rem; color: #444;">
            Този уеб сайт е разработен като <strong>Дипломен проект</strong> за придобиване на професионална квалификация в ПГЕА - гр. София. 
            Целта на платформата е да свързва амбициозни кадри с водещи работодатели, предоставяйки лесен и интуитивен интерфейс за търсене на работа.
        </p>
    </section>

    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        <article style="flex: 2; min-width: 300px; background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h2 style="color: #2c3e50;">Нашата Мисия</h2>
            <p>Стремим се да дигитализираме процеса по подбор на персонал, като го направим прозрачен и достъпен за всички. Вярваме, че правилната работа може да промени живота на човек.</p>
            
            <h2 style="color: #2c3e50; margin-top: 30px;">Технологии</h2>
            <p>За изработката на сайта са използвани следните технологии:</p>
            <ul style="color: #555;">
                <li><strong>HTML5 & CSS3</strong> - за структура и дизайн.</li>
                <li><strong>PHP</strong> - за сървърна логика.</li>
                <li><strong>MySQL</strong> - за управление на базата данни.</li>
                <li><strong>JavaScript</strong> - за интерактивност и потребителско изживяване.</li>
            </ul>
        </article>

        <aside style="flex: 1; min-width: 300px; background: #f9f9f9; padding: 30px; border-radius: 15px; border: 1px dashed #3498db;">
            <h3 style="color: #2c3e50; margin-bottom: 20px;">Често задавани въпроси</h3>
            
            <div class="faq-item" style="margin-bottom: 15px;">
                <button onclick="toggleFAQ(1)" style="width: 100%; text-align: left; padding: 10px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                    Безплатно ли е? [+]
                </button>
                <div id="faq1" style="display: none; padding: 10px; background: white; border: 1px solid #ddd; border-top: none;">
                    Да, използването на портала е напълно безплатно за всички потребители.
                </div>
            </div>

            <div class="faq-item" style="margin-bottom: 15px;">
                <button onclick="toggleFAQ(2)" style="width: 100%; text-align: left; padding: 10px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                    Как да кандидатствам? [+]
                </button>
                <div id="faq2" style="display: none; padding: 10px; background: white; border: 1px solid #ddd; border-top: none;">
                    Трябва да си регистриран потребител, да избереш обява и да натиснеш бутона "Кандидатствай".
                </div>
            </div>
        </aside>
    </div>
</main>

<script>
function toggleFAQ(id) {
    const element = document.getElementById('faq' + id);
    if (element.style.display === "none") {
        element.style.display = "block";
    } else {
        element.style.display = "none";
    }
}
</script>

<?php include 'footer.php'; ?>