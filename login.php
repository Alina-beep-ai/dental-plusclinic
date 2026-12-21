<?php $pageTitle = 'Вход'; ?>

<section class="page-header">
    <div class="container">
        <h1>Вход в личный кабинет</h1>
        <p>Для пациентов и сотрудников клиники</p>
    </div>
</section>

<section class="booking-page">
    <div class="container">
        <div class="booking-box" style="max-width:480px;">
            <h2>Авторизация</h2>
            <p class="lead">Введите логин и пароль</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert error">Неверный логин или пароль</div>
            <?php endif; ?>

            <form method="post" action="index.php">
                <div class="form-group">
                    <label for="login">Логин (телефон или email)</label>
                    <input type="text" id="login" name="login" required>
                </div>
                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" name="do_login" class="btn btn-primary" style="width:100%;">Войти</button>
            </form>

            <p style="margin-top:20px;text-align:center;font-size:0.9rem;color:#5a6a75;">
                Нет аккаунта? При первой записи он создаётся автоматически.<br>
                <a href="index.php?page=booking" style="color:#4bb3b0;">Записаться на приём</a>
            </p>
        </div>
    </div>
</section>
