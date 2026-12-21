<?php 
$pageTitle = 'Панель администратора';
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: index.php?page=login');
    exit;
}
?>

<section class="page-header">
    <div class="container">
        <h1>Панель администратора</h1>
        <p>Управление записями пациентов</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;flex-wrap:wrap;gap:15px;">
            <h2 style="margin:0;">Все записи</h2>
            <a href="index.php?page=logout" class="btn btn-outline">Выйти</a>
        </div>

        <?php if (empty($appointments)): ?>
            <div style="background:#fff;padding:40px;border-radius:12px;text-align:center;border:1px solid #e8eef0;">
                <p style="color:#5a6a75;">Записей пока нет</p>
            </div>
        <?php else: ?>
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Дата</th>
                        <th>Время</th>
                        <th>Пациент</th>
                        <th>Телефон</th>
                        <th>Врач</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td><?php echo date('d.m.Y', strtotime($a['appointment_date'])); ?></td>
                        <td><?php echo substr($a['appointment_time'], 0, 5); ?></td>
                        <td><?php echo htmlspecialchars($a['fio'] ?? '—'); ?></td>
                        <td><?php echo htmlspecialchars($a['phone'] ?? '—'); ?></td>
                        <td><?php echo htmlspecialchars($a['doctor_name'] ?? '—'); ?></td>
                        <td><?php echo htmlspecialchars($a['status'] ?? 'Оформлена'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>
