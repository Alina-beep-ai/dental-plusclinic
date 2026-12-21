<?php
// pages/doctor.php — страница врачей
?>
<section class="page-header">
    <div class="container">
        <h1>Наши врачи</h1>
        <p>Опытные специалисты, которые заботятся о вашей улыбке</p>
    </div>
</section>

<section class="doctors-section section">
    <div class="container">
        <div class="doctors-grid">
            <?php if (!empty($doctors)): ?>
                <?php foreach ($doctors as $doctor): ?>
                    <div class="doctor-card">
                        <div class="doctor-photo">
                            <?php if (!empty($doctor['photo_url'])): ?>
                                <img src="<?= htmlspecialchars($doctor['photo_url']) ?>" 
                                     alt="<?= htmlspecialchars($doctor['fio'] ?? 'Врач') ?>"
                                     style="width:100%; height:100%; object-fit:cover; object-position: top center;">
                            <?php else: ?>
                                <?= mb_substr($doctor['fio'] ?? 'В', 0, 1, 'UTF-8') ?>
                            <?php endif; ?>
                        </div>
                        <div class="doctor-info">
                            <h3><?= htmlspecialchars($doctor['fio'] ?? 'Врач') ?></h3>
                            <div class="doctor-spec"><?= htmlspecialchars($doctor['specialization'] ?? 'Стоматолог') ?></div>
                            <div class="doctor-exp">
                                <?php if (!empty($doctor['experience'])): ?>
                                    Стаж: <?= (int)$doctor['experience'] ?> лет
                                <?php else: ?>
                                    Опытный специалист
                                <?php endif; ?>
                            </div>
                            <a href="index.php?page=booking&doctor_id=<?= (int)$doctor['id'] ?>" class="btn btn-outline"
                               aria-label="Записаться к врачу <?= htmlspecialchars($doctor['fio'] ?? '') ?>">
                                Записаться к <?= htmlspecialchars($doctor['fio'] ?? 'специалисту') ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center; grid-column: 1/-1;">Врачи пока не добавлены</p>
            <?php endif; ?>
        </div>
    </div>
</section>