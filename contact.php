<?php
include 'db.php';
session_start();
include 'header.php';
?>

<main style="max-width: 1000px; margin: 40px auto; padding: 20px;">
    <h2 style="text-align: center;">Контакти</h2>
    <div style="display: flex; gap: 30px; flex-wrap: wrap; margin-top: 30px;">
        
        <div style="flex: 1; min-width: 300px; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <form id="contactJS">
                <input type="text" id="cName" placeholder="Вашето име" required style="width:100%; padding:10px; margin-bottom:15px;">
                <input type="email" id="cEmail" placeholder="Вашият Имейл" required style="width:100%; padding:10px; margin-bottom:15px;">
                <textarea id="cMsg" placeholder="Вашето съобщение" rows="5" required style="width:100%; padding:10px; margin-bottom:15px;"></textarea>
                <button type="submit" class="btn-more" style="width:100%; border:none; padding:12px; cursor:pointer;">Изпрати съобщение</button>
            </form>
            <p id="jsStatus" style="margin-top:15px; font-weight:bold; text-align:center;"></p>
        </div>

        <div style="flex: 1; min-width: 300px;">
             <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2933.565882970597!2d23.2731855154662!3d42.67056097916726!2m3!1f0!2f0!3f0!3m2!1i1024!2i1024!4f13.1!3m3!1m2!1s0x40aa8514032d64f1%3A0xc664155b95574c84!2z0J_Qk9CV0JA!5e0!3m2!1sbg!2sbg!4v1700000000000!5m2!1sbg!2sbg" width="100%" height="300" style="border:0; border-radius:8px;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</main>

<script>
document.getElementById('contactJS').addEventListener('submit', function(e) {
    e.preventDefault();
    const name = document.getElementById('cName').value;
    const status = document.getElementById('jsStatus');
    
    status.style.color = "#27ae60";
    status.innerText = "Благодарим Ви, " + name + "! Вашето съобщение беше изпратено чрез JS.";
    this.reset();
});
</script>

<?php include 'footer.php'; ?>