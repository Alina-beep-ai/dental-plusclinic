<?php
// pages/subscribe.php — обработка формы подписки
$pageTitle = 'Подписка на рассылку';
$subscribeMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscribe'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $agree = isset($_POST['agree']) && $_POST['agree'] === '1';

    if (!preg_match('/^[А-Яа-яЁёA-Za-z\s\-]{2,50}$/u', $name)) {
        $subscribeMessage = '<div class="alert error">Введите корректное имя (от 2 до 50 букв).</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $subscribeMessage = '<div class="alert error">Введите корректный e-mail.</div>';
    } elseif (!$agree) {
        $subscribeMessage = '<div class="alert error">Необходимо согласие на обработку персональных данных.</div>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO subscribers (name, email, agree, created_at) VALUES (?, ?, 1, NOW())");
            $stmt->execute([$name, $email]);
            $subscribeMessage = '<div class="alert success">Вы успешно подписаны! Проверьте почту для подтверждения.</div>';
        } catch (Exception $e) {
            $subscribeMessage = '<div class="alert error">Не удалось оформить подписку. Попробуйте позже.</div>';
        }
    }
}
?>

<section class="page-header">
    <div class="container">
        <h1>Подписка на рассылку</h1>
        <p>Советы по уходу за зубами, акции и скидка 10 % на первую консультацию</p>
    </div>
</section>

<section class="booking-page">
    <div class="container">
        <div class="booking-box" style="max-width:520px;">
            <h2>Подпишитесь на рассылку</h2>
            <p class="lead">Советы по уходу за зубами, акции и скидка 10 % на первую консультацию.</p>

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