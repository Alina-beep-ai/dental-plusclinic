<?php $pageTitle = 'Главная'; ?>

<!-- HERO -->
<section class="hero">
    <div class="bubble b1"></div><div class="bubble b2"></div><div class="bubble b3"></div><div class="bubble b4"></div><div class="bubble b5"></div><div class="bubble b6"></div><div class="bubble b7"></div><div class="bubble b8"></div><div class="bubble b9"></div><div class="bubble b10"></div><div class="bubble b11"></div><div class="bubble b12"></div>

    <div class="container hero-inner">
        <div class="hero-text">
            <h1>Современная стоматология<br>с <span>заботой о каждом</span></h1>
            <p class="hero-lead">Полный спектр услуг: терапия, хирургия, имплантация, ортодонтия и эстетика. Онлайн-запись 24/7, прозрачные цены и врачи с опытом от 8 лет.</p>
            
            <div class="hero-features">
                <div class="hero-feature"><i>✓</i> Без очередей</div>
                <div class="hero-feature"><i>✓</i> Гарантия на все работы</div>
                <div class="hero-feature"><i>✓</i> Цифровая диагностика</div>
                <div class="hero-feature"><i>✓</i> Рассрочка 0%</div>
            </div>

            <div class="hero-btns">
                <a href="index.php?page=booking" class="btn btn-cta btn-lg">Записаться онлайн</a>
                <a href="index.php?page=prices" class="btn btn-outline btn-lg">Смотреть цены</a>
            </div>
        </div>

        <div class="hero-right">
            <div class="hero-visual">
                <img src="images/tooth-400.webp"
                     srcset="images/tooth-400.webp 400w, images/tooth-800.webp 800w"
                     sizes="(max-width: 768px) 160px, 240px"
                     alt="Стилизованное изображение зуба"
                     width="240" height="240"
                     loading="lazy"
                     class="floating-tooth">
            </div>
            <div class="hero-card">
                <h3>Быстрая запись</h3>
                <form method="post" action="index.php?page=booking">
                    <div class="form-group">
                        <label for="hero-fio">Ваше имя</label>
                        <input type="text" id="hero-fio" name="fio" placeholder="Иван Иванов" required autocomplete="name">
                    </div>
                    <div class="form-group">
                        <label for="hero-phone">Телефон</label>
                        <input type="tel" id="hero-phone" name="phone" placeholder="+7 (___) ___-__-__" required autocomplete="tel">
                    </div>
                    <div class="form-group">
                        <label for="hero-service">Услуга</label>
                        <select id="hero-service" name="service_id" required>
                            <option value="">Выберите услугу</option>
                            <?php foreach ($services as $s): ?>
                                <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['title']); ?></option>
                            <?php endforeach; ?>
                            <?php if (empty($services)): ?>
                                <option value="1">Консультация</option>
                                <option value="2">Лечение кариеса</option>
                                <option value="3">Профессиональная гигиена</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <button type="submit" name="book_appointment" class="btn btn-accent" style="width:100%;">Записаться</button>
                </form>
                <p style="font-size:0.8rem;color:#7A969A;margin-top:10px;text-align:center;">Подтвердим запись в течение 15 минут</p>
            </div>
        </div>
    </div>
</section>

<!-- Преимущества -->
<div class="container">
    <div class="advantages">
        <div class="advantages-grid">
            <div class="adv-item" tabindex="0">
                <div class="adv-icon">1</div>
                <h3>Онлайн-запись</h3>
                <p>Выбирайте врача и время сами, без звонков и ожидания на линии</p>
            </div>
            <div class="adv-item" tabindex="0">
                <div class="adv-icon">2</div>
                <h3>Опытные врачи</h3>
                <p>Специалисты со стажем от 8 лет и регулярным повышением квалификации</p>
            </div>
            <div class="adv-item" tabindex="0">
                <div class="adv-icon">3</div>
                <h3>Прозрачные цены</h3>
                <p>Фиксированный прайс без скрытых доплат. Стоимость известна до начала лечения</p>
            </div>
            <div class="adv-item" tabindex="0">
                <div class="adv-icon">4</div>
                <h3>Гарантия качества</h3>
                <p>Официальная гарантия на все виды работ и материалы</p>
            </div>
        </div>
    </div>
</div>

<!-- Акции -->
<section class="section promos-section">
    <div class="container">
        <h2 class="section-title">Акции и спецпредложения</h2>
        <p class="section-subtitle">Выгодные условия на популярные услуги. Акции действуют при записи через сайт</p>

        <div class="promos-grid">
            <div class="promo-card">
                <span class="promo-badge">−20%</span>
                <h3>Профессиональная гигиена</h3>
                <p>Ультразвук + Air-Flow + полировка. Идеальная чистота и профилактика кариеса.</p>
                <div>
                    <span class="promo-price">3 600 ₽</span>
                    <span class="promo-old">4 500 ₽</span>
                </div>
            </div>
            <div class="promo-card">
                <span class="promo-badge">Комплекс</span>
                <h3>Имплант «под ключ»</h3>
                <p>Имплант + абатмент + коронка. Фиксированная цена без скрытых доплат.
                   <a href="index.php?page=services">Подробнее об имплантации</a>.</p>
                <div>
                    <span class="promo-price">от 49 900 ₽</span>
                    <span class="promo-old">от 55 000 ₽</span>
                </div>
            </div>
            <div class="promo-card">
                <span class="promo-badge">Новым пациентам</span>
                <h3>Первичная консультация</h3>
                <p>Осмотр, диагностика и план лечения. При записи онлайн — со скидкой.</p>
                <div>
                    <span class="promo-price">990 ₽</span>
                    <span class="promo-old">1 500 ₽</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Услуги -->
<section class="section services-preview">
    <div class="container">
        <h2 class="section-title">Направления и услуги</h2>
        <p class="section-subtitle">Мы оказываем полный спектр стоматологических услуг для взрослых и детей. Каждое направление ведёт профильный специалист.</p>

        <div class="services-grid">
            <div class="service-card" tabindex="0">
                <div class="service-icon">Т</div>
                <h3>Терапия</h3>
                <p>Лечение кариеса, пульпита, периодонтита. Эстетические реставрации и профессиональная гигиена полости рта.</p>
                <div class="service-meta">
                    <span class="service-price">от 3 500 ₽</span>
                    <span class="service-duration">30–90 мин</span>
                </div>
            </div>
            <div class="service-card" tabindex="0">
                <div class="service-icon">Х</div>
                <h3>Хирургия</h3>
                <p>Удаление зубов любой сложности, в том числе ретинированных. Костная пластика и пластика мягких тканей.</p>
                <div class="service-meta">
                    <span class="service-price">от 4 500 ₽</span>
                    <span class="service-duration">40–120 мин</span>
                </div>
            </div>
            <div class="service-card" tabindex="0">
                <div class="service-icon">И</div>
                <h3>Имплантация</h3>
                <p>Установка имплантов премиум-класса. Одномоментная и двухэтапная имплантация с гарантией до 10 лет.</p>
                <div class="service-meta">
                    <span class="service-price">от 35 000 ₽</span>
                    <span class="service-duration">60–120 мин</span>
                </div>
            </div>
            <div class="service-card" tabindex="0">
                <div class="service-icon">О</div>
                <h3>Ортодонтия</h3>
                <p>Исправление прикуса брекет-системами и элайнерами. Лечение взрослых и подростков.</p>
                <div class="service-meta">
                    <span class="service-price">от 45 000 ₽</span>
                    <span class="service-duration">курс</span>
                </div>
            </div>
            <div class="service-card" tabindex="0">
                <div class="service-icon">П</div>
                <h3>Протезирование</h3>
                <p>Коронки, виниры, мосты и съёмные протезы. Цифровое моделирование улыбки.</p>
                <div class="service-meta">
                    <span class="service-price">от 18 000 ₽</span>
                    <span class="service-duration">2–3 визита</span>
                </div>
            </div>
            <div class="service-card" tabindex="0">
                <div class="service-icon">Э</div>
                <h3>Эстетика</h3>
                <p>Профессиональное отбеливание, виниры и художественная реставрация для идеальной улыбки.</p>
                <div class="service-meta">
                    <span class="service-price">от 12 000 ₽</span>
                    <span class="service-duration">60–90 мин</span>
                </div>
            </div>
        </div>

        <div style="text-align:center;margin-top:36px;">
            <a href="index.php?page=services" class="btn btn-primary">Все услуги и подробности</a>
        </div>
    </div>
</section>

<!-- О клинике кратко -->
<section class="section about-preview">
    <div class="container about-grid">
        <div class="about-content">
            <h2>Клиника, которой можно доверять</h2>
            <p>«Дентал Плюс» — современная стоматология полного цикла в Москве. Мы объединили опытных врачей, цифровое оборудование и комфортную атмосферу, чтобы лечение было предсказуемым и спокойным.</p>
            <p>Каждый пациент проходит подробную диагностику. План лечения согласовывается до начала работ, а стоимость фиксируется. Мы работаем только с сертифицированными материалами и даём официальную гарантию.</p>
            <div class="about-stats">
                <div class="stat-item">
                    <span class="stat-num">12+</span>
                    <span class="stat-label">лет на рынке</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num">8</span>
                    <span class="stat-label">врачей</span>
                </div>
                <div class="stat-item">
                    <span class="stat-num">15 000+</span>
                    <span class="stat-label">пациентов</span>
                </div>
            </div>
        </div>
        <div class="about-image">
            <img src="/clinic/a.png" alt="Современное оборудование клиники" style="width: 100%; height: 100%; object-fit: cover; border-radius: 18px;" loading="lazy" width="600" height="400">
        </div>
    </div>
</section>

<!-- Врачи -->
<section class="doctors-section section">
    <div class="container">
        <h2 class="section-title">Наши врачи</h2>
        <p class="section-subtitle">Команда специалистов с клиническим опытом и регулярным обучением в России и за рубежом</p>

        <div class="doctors-grid">
            <?php 
            $doctorsShow = array_slice($doctors, 0, 6); 
            if (empty($doctorsShow)): 
            ?>
                <p style="text-align:center; grid-column: 1/-1;">Врачи пока не добавлены</p>
            <?php else: ?>
                <?php foreach ($doctorsShow as $doctor): ?>
                    <div class="doctor-card">
                        <div class="doctor-photo">
                            <?php if (!empty($doctor['photo_url'])): ?>
                                <img src="<?= htmlspecialchars($doctor['photo_url']) ?>" 
                                     alt="<?= htmlspecialchars($doctor['fio'] ?? 'Врач') ?>"
                                     loading="lazy"
                                     width="300" height="300"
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
                            <a href="index.php?page=booking&doctor_id=<?= (int)$doctor['id'] ?>" class="btn btn-outline">Записаться</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Этапы лечения -->
<section class="section steps-section">
    <div class="container">
        <h2 class="section-title">Как проходит лечение</h2>
        <p class="section-subtitle">Прозрачный процесс от первого визита до результата</p>

        <div class="steps-grid">
            <div class="step-item">
                <div class="step-num">1</div>
                <h4>Запись и консультация</h4>
                <p>Онлайн или по телефону. Врач проводит осмотр и диагностику</p>
            </div>
            <div class="step-item">
                <div class="step-num">2</div>
                <h4>План лечения</h4>
                <p>Составляем подробный план с этапами и фиксированной стоимостью</p>
            </div>
            <div class="step-item">
                <div class="step-num">3</div>
                <h4>Лечение</h4>
                <p>Работаем по утверждённому плану. Комфорт и контроль на каждом этапе</p>
            </div>
            <div class="step-item">
                <div class="step-num">4</div>
                <h4>Контроль и гарантия</h4>
                <p>Рекомендации по уходу и официальная гарантия на выполненные работы</p>
            </div>
        </div>
    </div>
</section>

<!-- Отзывы -->
<section class="section reviews-section">
    <div class="container">
        <h2 class="section-title">Отзывы пациентов</h2>
        <p class="section-subtitle">Реальные истории людей, которые доверили нам свою улыбку</p>

        <div class="reviews-grid">
            <div class="review-card">
                <div class="stars">★★★★★</div>
                <p class="review-text">«Лечила пульпит у Ивановой. Всё прошло спокойно, без боли. Объяснили каждый шаг. Записалась через сайт — очень удобно.»</p>
                <div class="review-author">
                    <div class="author-avatar">А</div>
                    <div>
                        <strong>Анна К.</strong>
                        <span>Терапия, октябрь 2025</span>
                    </div>
                </div>
            </div>
            <div class="review-card">
                <div class="stars">★★★★★</div>
                <p class="review-text">«Поставил имплант у Козлова. Операция заняла меньше часа. Через 4 месяца — коронка. Всё прижилось отлично, рекомендую.»</p>
                <div class="review-author">
                    <div class="author-avatar">Д</div>
                    <div>
                        <strong>Дмитрий С.</strong>
                        <span>Имплантация, сентябрь 2025</span>
                    </div>
                </div>
            </div>
            <div class="review-card">
                <div class="stars">★★★★★</div>
                <p class="review-text">«Дочке ставили брекеты. Врач очень внимательная, всё рассказала. Результат через 1,5 года превзошёл ожидания.»</p>
                <div class="review-author">
                    <div class="author-avatar">Е</div>
                    <div>
                        <strong>Елена М.</strong>
                        <span>Ортодонтия, 2024–2025</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section faq-section">
    <div class="container">
        <h2 class="section-title">Частые вопросы</h2>
        <p class="section-subtitle">Ответы на то, что пациенты спрашивают чаще всего</p>

        <div class="faq-list">
            <div class="faq-item">
                <div class="faq-question">Как записаться на приём онлайн?</div>
                <div class="faq-answer">Выберите услугу и врача на сайте, укажите удобную дату и время, оставьте имя и телефон. Система проверит свободный слот и создаст запись. Администратор подтвердит её в течение 15 минут.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Можно ли отменить или перенести запись?</div>
                <div class="faq-answer">Да. Зайдите в личный кабинет или позвоните по телефону не позднее чем за 24 часа до приёма. Мы перенесём запись на другое удобное время.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Какие гарантии вы даёте?</div>
                <div class="faq-answer">
                    На терапевтическое лечение — от 1 года, на протезирование и имплантацию — от 3 до 10 лет в зависимости от материалов и системы имплантов. Гарантия оформляется письменно.
                    Подробнее — в разделе <a href="index.php?page=about#guarantees">Гарантии клиники</a>.
                </div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Есть ли рассрочка или оплата частями?</div>
                <div class="faq-answer">Да, доступна беспроцентная рассрочка на срок до 12 месяцев через банки-партнёры. Условия уточняйте у администратора при составлении плана лечения.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Нужно ли готовиться к первому визиту?</div>
                <div class="faq-answer">Принесите паспорт и, если есть, предыдущие снимки или выписки. Если у вас есть аллергия на препараты — обязательно сообщите врачу. Специальной подготовки обычно не требуется.</div>
            </div>
        </div>
    </div>
</section>