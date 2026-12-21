<?php
// includes/footer.php — подвал сайта + форма подписки
?>
<footer>
    <div class="container">
        <div class="footer-simple">
            <div class="footer-logo">Дентал <span>Плюс</span></div>
            <p>Современная стоматология с заботой о каждом</p>
            <div class="footer-links">
                <a href="index.php">Главная</a>
                <a href="index.php?page=services">Услуги</a>
                <a href="index.php?page=prices">Цены</a>
                <a href="index.php?page=doctors">Врачи</a>
                <a href="index.php?page=about">О клинике</a>
                <a href="index.php?page=booking">Онлайн-запись</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 Клиника «Дентал Плюс». Москва, ул. Примерная, 10. Телефон: <a href="tel:+74951234567">+7 (495) 123-45-67</a></p>
        </div>
    </div>
</footer>

<section class="subscribe-section">
    <div class="container">
        <div class="subscribe-box">
            <h3>Подпишитесь на рассылку</h3>
            <p>Советы по уходу за зубами, акции и скидка 10 % на первую консультацию.</p>

            <?php if (!empty($subscribeMessage)) echo $subscribeMessage; ?>

            <form method="post" action="index.php?page=subscribe" id="subscribe-form">
                <div class="form-group">
                    <label for="sub-name">Имя *</label>
                    <input type="text" id="sub-name" name="name" placeholder="Ваше имя" required
                           minlength="2" maxlength="50" autocomplete="name">
                </div>
                <div class="form-group">
                    <label for="sub-email">E-mail *</label>
                    <input type="email" id="sub-email" name="email" placeholder="you@example.com" required
                           autocomplete="email">
                </div>
                <div class="form-group checkbox-group">
                    <input type="checkbox" id="sub-agree" name="agree" value="1" required>
                    <label for="sub-agree">Даю согласие на обработку персональных данных и получение рассылки</label>
                </div>
                <button type="submit" name="subscribe" id="sub-btn" class="btn btn-primary" disabled>
                    Подписаться
                </button>
            </form>
        </div>
    </div>
</section>

<script>
    const agree = document.getElementById('sub-agree');
    const btn = document.getElementById('sub-btn');
    if (agree && btn) {
        agree.addEventListener('change', () => {
            btn.disabled = !agree.checked;
        });
    }
</script>
</body>
</html>