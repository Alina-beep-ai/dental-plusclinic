<?php 
$pageTitle = 'Личный кабинет';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}
?>

<section class="page-header">
    <div class="container">
        <h1>Личный кабинет</h1>
        <p>История ваших записей и управление ими</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;flex-wrap:wrap;gap:15px;">
            <h2 style="margin:0;">Мои записи</h2>
            <div>
                <a href="index.php?page=booking" class="btn btn-primary">Новая запись</a>
                <a href="index.php?page=logout" class="btn btn-outline" style="margin-left:10px;">Выйти</a>
            </div>
        </div>

        <?php if (empty($appointments)): ?>
            <div style="background:#fff;padding:40px;border-radius:12px;text-align:center;border:1px solid #e8eef0;">
                <p style="color:#5a6a75;margin-bottom:20px;">У вас пока нет записей</p>
                <a href="index.php?page=booking" class="btn btn-primary">Записаться на приём</a>
            </div>
        <?php else: ?>
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Дата</th>
                        <th>Время</th>
                        <th>Врач</th>
                        <th>Услуга</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td><?php echo date('d.m.Y', strtotime($a['appointment_date'])); ?></td>
                        <td><?php echo substr($a['appointment_time'], 0, 5); ?></td>
                        <td><?php echo htmlspecialchars($a['doctor_name'] ?? '—'); ?></td>
                        <td><?php echo htmlspecialchars($a['service_title'] ?? '—'); ?></td>
                        <td><?php echo htmlspecialchars($a['status'] ?? 'Оформлена'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>
