<footer style="background-color: #2c3e50; color: white; padding: 50px 0 20px 0; margin-top: 60px;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 40px; margin-bottom: 40px;">
            
            <div style="flex: 1; min-width: 280px;">
                <h4 style="color: #3498db; margin-bottom: 20px; font-size: 1.2rem;">JobPortal</h4>
                <p style="font-size: 0.95rem; color: #bdc3c7; line-height: 1.6;">
                    Иновативна платформа за търсене на работа и кариерно развитие. Разработена като дипломен проект за професионална квалификация.
                </p>
            </div>

            <div style="flex: 1; min-width: 200px;">
                <h4 style="color: #3498db; margin-bottom: 20px; font-size: 1.2rem;">Последвайте ни</h4>
                <div style="display: flex; gap: 20px;">
                    <a href="https://facebook.com" target="_blank" class="social-icon" style="color: #bdc3c7; font-size: 1.8rem; transition: 0.3s;"><i class="fab fa-facebook"></i></a>
                    <a href="https://linkedin.com" target="_blank" class="social-icon" style="color: #bdc3c7; font-size: 1.8rem; transition: 0.3s;"><i class="fab fa-linkedin"></i></a>
                    <a href="https://instagram.com" target="_blank" class="social-icon" style="color: #bdc3c7; font-size: 1.8rem; transition: 0.3s;"><i class="fab fa-instagram"></i></a>
                    <a href="https://twitter.com" target="_blank" class="social-icon" style="color: #bdc3c7; font-size: 1.8rem; transition: 0.3s;"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div style="flex: 1; min-width: 250px;">
                <h4 style="color: #3498db; margin-bottom: 20px; font-size: 1.2rem;">Контакти</h4>
                <p style="font-size: 0.9rem; color: #bdc3c7; margin-bottom: 10px;">
                    <i class="fas fa-map-marker-alt" style="color: #3498db; margin-right: 10px;"></i> гр. София, ПГЕА
                </p>
                <p style="font-size: 0.9rem; color: #bdc3c7; margin-bottom: 10px;">
                    <i class="fas fa-phone" style="color: #3498db; margin-right: 10px;"></i> +359 888 000 000
                </p>
                <p style="font-size: 0.9rem; color: #bdc3c7;">
                    <i class="fas fa-envelope" style="color: #3498db; margin-right: 10px;"></i> support@jobportal.bg
                </p>
            </div>
        </div>

        <hr style="border: 0; border-top: 1px solid #3e4f5f; margin-bottom: 20px;">
        
        <div style="text-align: center; color: #7f8c8d; font-size: 0.85rem;">
            <p>&copy; <?php echo date("Y"); ?> JobPortal - Всички права запазени. Изработено от Александър Григоров.</p>
        </div>
    </div>
</footer>

<button id="backToTop" title="Нагоре" style="display:none; position:fixed; bottom:30px; right:30px; background: #3498db; color:white; border:none; width:45px; height:45px; border-radius:50%; cursor:pointer; font-size:20px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 1000;">
    <i class="fas fa-chevron-up"></i>
</button>

<script>
    // 1. Back to Top функционалност
    const backBtn = document.getElementById('backToTop');
    window.onscroll = function() {
        if (document.body.scrollTop > 400 || document.documentElement.scrollTop > 400) {
            backBtn.style.display = "block";
        } else {
            backBtn.style.display = "none";
        }
    };
    backBtn.onclick = function() {
        window.scrollTo({top: 0, behavior: 'smooth'});
    };

    // 2. Интерактивни социални икони (Hover ефект)
    const socialIcons = document.querySelectorAll('.social-icon');
    socialIcons.forEach(icon => {
        icon.addEventListener('mouseenter', () => {
            icon.style.color = '#3498db';
            icon.style.transform = 'scale(1.2)';
        });
        icon.addEventListener('mouseleave', () => {
            icon.style.color = '#bdc3c7';
            icon.style.transform = 'scale(1)';
        });
    });

    // 3. Плавно зареждане на страниците
    document.addEventListener("DOMContentLoaded", function() {
        document.body.style.opacity = "0";
        document.body.style.transition = "opacity 0.6s ease-in-out";
        setTimeout(() => { document.body.style.opacity = "1"; }, 50);
    });
</script>

</body>
</html>