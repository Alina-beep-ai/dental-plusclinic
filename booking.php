<?php $pageTitle = 'Онлайн-запись'; ?>

<section class="page-header">
    <div class="container">
        <h1>Онлайн-запись на приём</h1>
        <p>Выберите врача, услугу и удобное время. Система автоматически проверит свободные слоты</p>
    </div>
</section>

<section class="booking-page">
    <div class="container">
        <div class="booking-box">
            <h2>Форма записи</h2>
            <p class="lead">Заполните все поля. После отправки администратор подтвердит запись в течение 15 минут.</p>

            <?php if (!empty($message)) echo $message; ?>

            <form method="post" action="index.php?page=booking">
                <div class="form-group">
                    <label for="fio">ФИО *</label>
                    <input type="text" id="fio" name="fio" placeholder="Иванов Иван Иванович" required autocomplete="name">
                </div>

                <div class="form-group">
                    <label for="phone">Телефон *</label>
                    <input type="tel" id="phone" name="phone" placeholder="+7 (900) 123-45-67" required autocomplete="tel">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="doctor_id">Врач *</label>
                        <select id="doctor_id" name="doctor_id" required>
                            <option value="">Выберите врача</option>
                            <?php foreach ($doctors as $d): ?>
                                <option value="<?php echo $d['id']; ?>" <?php echo (isset($_GET['doctor_id']) && $_GET['doctor_id'] == $d['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($d['fio'] ?? 'Врач'); ?>
                                </option>
                            <?php endforeach; ?>
                            <?php if (empty($doctors)): ?>
                                <option value="1">Иванова П. С. — терапевт</option>
                                <option value="2">Козлов С. А. — хирург-имплантолог</option>
                                <option value="3">Егорова М. В. — ортодонт</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="service_id">Услуга *</label>
                        <select id="service_id" name="service_id" required>
                            <option value="">Выберите услугу</option>
                            <?php foreach ($services as $s): ?>
                                <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['title']); ?> — <?php echo number_format($s['price'] ?? 0, 0, '', ' '); ?> ₽</option>
                            <?php endforeach; ?>
                            <?php if (empty($services)): ?>
                                <option value="1">Консультация — 1 500 ₽</option>
                                <option value="2">Лечение кариеса — от 3 500 ₽</option>
                                <option value="3">Профессиональная гигиена — 4 500 ₽</option>
                                <option value="4">Удаление зуба — от 4 500 ₽</option>
                                <option value="5">Имплантация — от 35 000 ₽</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="date">Дата *</label>
                        <input type="date" id="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="time">Время *</label>
                        <select id="time" name="time" required>
                            <option value="">Выберите время</option>
                            <option value="09:00:00">09:00</option>
                            <option value="09:30:00">09:30</option>
                            <option value="10:00:00">10:00</option>
                            <option value="10:30:00">10:30</option>
                            <option value="11:00:00">11:00</option>
                            <option value="11:30:00">11:30</option>
                            <option value="12:00:00">12:00</option>
                            <option value="12:30:00">12:30</option>
                            <option value="14:00:00">14:00</option>
                            <option value="14:30:00">14:30</option>
                            <option value="15:00:00">15:00</option>
                            <option value="15:30:00">15:30</option>
                            <option value="16:00:00">16:00</option>
                            <option value="16:30:00">16:30</option>
                            <option value="17:00:00">17:00</option>
                            <option value="17:30:00">17:30</option>
                            <option value="18:00:00">18:00</option>
                            <option value="18:30:00">18:30</option>
                            <option value="19:00:00">19:00</option>
                            <option value="19:30:00">19:30</option>
                        </select>
                    </div>
                </div>

                <button type="submit" name="book_appointment" class="btn btn-primary btn-lg" style="width:100%;margin-top:10px;">
                    Записаться на приём
                </button>
            </form>

            <p style="margin-top:20px;font-size:0.85rem;color:#7a8a94;text-align:center;">
                Нажимая кнопку, вы соглашаетесь с <a href="#" style="color:#4bb3b0;">политикой обработки персональных данных</a>
            </p>
        </div>
    </div>
</section>