<?php
// index.php
// Главная (и единственная) страница SPA "Агрофермер".
// Контент секций отрисован сразу на сервере для поисковых систем,
// переключение между разделами на клиенте делает script.js без перезагрузки.

session_start();
require_once __DIR__ . '/includes/functions.php';

$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Агрофермер — запчасти и навесное оборудование для сельхозтехники в Рязани</title>
    <meta name="description" content="ООО «Агрофермер» — продажа запчастей и навесного оборудования для сельскохозяйственной техники в Рязани и Рязанской области. Плуги, бороны, опрыскиватели, запчасти на трактора. Доставка по региону.">
    <meta name="keywords" content="запчасти для сельхозтехники, навесное оборудование, плуги купить, бороны, опрыскиватели, запчасти на трактор, сельхозтехника Рязань, агрофермер">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://agrofermer-ryazan.ru/">

    <!-- Open Graph для соцсетей -->
    <meta property="og:title" content="Агрофермер — запчасти и навесное оборудование">
    <meta property="og:description" content="Продажа запчастей и навесного оборудования для сельхозтехники в Рязани.">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ru_RU">

    <link rel="icon" href="assets/img/favicon.ico">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- разметка организации для поисковиков -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "ООО Агрофермер",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Рязань",
            "addressCountry": "RU"
        },
        "telephone": "+7-491-200-00-00"
    }
    </script>
</head>
<body>

<a href="#main-content" class="skip-link">Перейти к содержанию</a>

<header class="site-header">
    <div class="container header-inner">
        <a href="#home" class="logo" data-route="home">
            <img src="assets/img/logo-icon.svg" alt="" class="logo-icon" width="28" height="28"> Агрофермер
        </a>

        <button class="burger" id="burger" aria-label="Открыть меню" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="main-nav" aria-label="Основная навигация">
            <ul>
                <li><a href="#home" data-route="home">Главная</a></li>
                <li><a href="#catalog" data-route="catalog">Каталог</a></li>
                <li><a href="#about" data-route="about">О компании</a></li>
                <li><a href="#contacts" data-route="contacts">Контакты</a></li>
            </ul>
        </nav>
    </div>
</header>

<main id="main-content">

    <!-- ===================== ГЛАВНАЯ ===================== -->
    <section id="home" class="view" data-view="home">
        <div class="hero">
            <div class="container hero-inner">
                <div class="hero-text">
                    <h1>Запчасти и навесное оборудование <br>для сельхозтехники</h1>
                    <p class="hero-lead">
                        ООО «Агрофермер» работает в Рязани и Рязанской области.
                        Подбираем запчасти на трактора и комбайны, поставляем
                        плуги, бороны, опрыскиватели и другое навесное оборудование
                        под задачи вашего хозяйства.
                    </p>
                    <div class="hero-actions">
                        <a href="#catalog" class="btn btn-primary" data-route="catalog">Смотреть каталог</a>
                        <a href="#contacts" class="btn btn-outline" data-route="contacts">Оставить заявку</a>
                    </div>
                </div>
                <div class="hero-media">
                    <img src="assets/img/hero-tractor.svg" alt="Трактор с навесным плугом в поле" width="480" height="320">
                </div>
            </div>
            <div class="container">
                <div class="hero-stats" aria-label="Цифры о компании">
                    <div class="stat">
                        <span class="stat-num">12&nbsp;лет</span>
                        <span class="stat-label">на рынке</span>
                    </div>
                    <div class="stat">
                        <span class="stat-num">1&nbsp;500+</span>
                        <span class="stat-label">позиций на складе</span>
                    </div>
                    <div class="stat">
                        <span class="stat-num">24</span>
                        <span class="stat-label">района области с доставкой</span>
                    </div>
                </div>
            </div>
        </div>

        <section class="advantages container" aria-labelledby="adv-title">
            <h2 id="adv-title">Почему обращаются к нам</h2>
            <div class="cards-grid">
                <article class="card">
                    <h3>Подбор по марке техники</h3>
                    <p>Поможем найти нужную деталь или навеску под конкретную модель трактора или комбайна, даже если она снята с производства.</p>
                </article>
                <article class="card">
                    <h3>Свой склад в Рязани</h3>
                    <p>Большая часть позиций есть в наличии — не нужно ждать заказа из другого региона неделями.</p>
                </article>
                <article class="card">
                    <h3>Доставка по области</h3>
                    <p>Развозим заказы по районам Рязанской области собственным транспортом или транспортной компанией.</p>
                </article>
                <article class="card">
                    <h3>Консультация инженера</h3>
                    <p>Перед покупкой навесного оборудования специалист поможет рассчитать совместимость с вашей техникой.</p>
                </article>
            </div>
        </section>
    </section>

    <!-- ===================== КАТАЛОГ ===================== -->
    <section id="catalog" class="view" data-view="catalog" hidden>
        <div class="container">
            <h1>Каталог запчастей и навесного оборудования</h1>
            <p class="view-lead">Ниже — основные группы товаров. Для точного подбора по марке и модели техники свяжитесь с нашим менеджером через форму на странице «Контакты».</p>

            <div class="catalog-grid">
                <article class="catalog-card">
                    <img src="assets/img/icon-tractor.png" alt="" class="catalog-icon" width="64" height="64">
                    <h2>Запчасти для тракторов</h2>
                    <ul>
                        <li>Фильтры (масляные, топливные, воздушные)</li>
                        <li>Гидравлика и шланги высокого давления</li>
                        <li>Сцепление, диски, корзины</li>
                        <li>Элементы ходовой части</li>
                    </ul>
                </article>
                <article class="catalog-card">
                    <img src="assets/img/icon-combine.png" alt="" class="catalog-icon" width="64" height="64">
                    <h2>Запчасти для комбайнов</h2>
                    <ul>
                        <li>Ремни и цепи привода</li>
                        <li>Ножи и сегменты режущего аппарата</li>
                        <li>Подшипники и втулки</li>
                        <li>Элементы молотильного барабана</li>
                    </ul>
                </article>
                <article class="catalog-card">
                    <img src="assets/img/icon-plow.svg" alt="" class="catalog-icon" width="64" height="64">
                    <h2>Почвообрабатывающее навесное оборудование</h2>
                    <ul>
                        <li>Плуги отвальные и безотвальные</li>
                        <li>Бороны дисковые и зубовые</li>
                        <li>Культиваторы</li>
                        <li>Катки и каточные секции</li>
                    </ul>
                </article>
                <article class="catalog-card">
                    <img src="assets/img/icon-sprayer.svg" alt="" class="catalog-icon" width="64" height="64">
                    <h2>Оборудование для посева и опрыскивания</h2>
                    <ul>
                        <li>Сеялки навесные</li>
                        <li>Опрыскиватели прицепные и навесные</li>
                        <li>Распылители и форсунки</li>
                        <li>Емкости и насосы для опрыскивателей</li>
                    </ul>
                </article>
            </div>

            <p class="catalog-note">Полный прайс-лист с актуальными ценами и наличием уточняйте у менеджера по телефону, указанному в разделе «Контакты», — ассортимент обновляется еженедельно.</p>
        </div>
    </section>

    <!-- ===================== О КОМПАНИИ ===================== -->
    <section id="about" class="view" data-view="about" hidden>
        <div class="container">
            <h1>О компании «Агрофермер»</h1>

            <p>Компания «Агрофермер» работает на рынке сельскохозяйственной техники Рязанской области. Мы занимаемся поставкой запчастей для тракторов и комбайнов, а также продажей навесного оборудования для обработки почвы, посева и защиты растений.</p>

            <h2>Как мы работаем</h2>
            <ol class="process-list">
                <li><strong>Заявка.</strong> Вы оставляете заявку через сайт или звонок — указываете марку техники и что нужно подобрать.</li>
                <li><strong>Подбор.</strong> Инженер уточняет модель и год выпуска, подбирает подходящие позиции со склада или у поставщиков.</li>
                <li><strong>Согласование.</strong> Менеджер озвучивает цену, сроки и варианты доставки.</li>
                <li><strong>Доставка.</strong> Забираете самовывозом со склада в Рязани или получаете доставку по области.</li>
            </ol>

            <h2>Реквизиты</h2>
            <table class="info-table">
                <tbody>
                    <tr><th scope="row">Полное наименование</th><td>Общество с ограниченной ответственностью «Агрофермер»</td></tr>
                    <tr><th scope="row">Город</th><td>Рязань</td></tr>
                    <tr><th scope="row">Сфера деятельности</th><td>Продажа запчастей и навесного оборудования для сельхозтехники</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- ===================== КОНТАКТЫ ===================== -->
    <section id="contacts" class="view" data-view="contacts" hidden>
        <div class="container contacts-layout">
            <div class="contacts-info">
                <h1>Контакты</h1>
                <address>
                    <p><strong>Адрес:</strong> г. Рязань, ул. Пожалостина, 35</p>
                    <p><strong>Телефон:</strong> <a href="tel:+74912000000">+7 (491) 200-00-00</a></p>
                    <p><strong>Email:</strong> <a href="mailto:info@agrofermer-ryazan.ru">info@agrofermer-ryazan.ru</a></p>
                    <p><strong>Режим работы:</strong> пн–пт с 8:00 до 17:00, сб с 9:00 до 14:00</p>
                </address>
            </div>

            <div class="contacts-form-wrap">
                <h2>Оставить заявку</h2>
                <p>Укажите контакты — менеджер свяжется с вами для уточнения деталей.</p>

                <form id="request-form" class="request-form" novalidate>
                    <input type="hidden" name="csrf_token" id="csrf_token" value="<?php echo safe($csrfToken); ?>">

                    <div class="form-group">
                        <label for="f-name">Имя*</label>
                        <input type="text" id="f-name" name="name" required minlength="2" maxlength="100" autocomplete="name">
                    </div>

                    <div class="form-group">
                        <label for="f-phone">Телефон*</label>
                        <input type="tel" id="f-phone" name="phone" required autocomplete="tel" placeholder="+7 900 000-00-00">
                    </div>

                    <div class="form-group">
                        <label for="f-email">E-mail</label>
                        <input type="email" id="f-email" name="email" maxlength="150" autocomplete="email">
                    </div>

                    <div class="form-group">
                        <label for="f-message">Сообщение</label>
                        <textarea id="f-message" name="message" rows="4" maxlength="1000" placeholder="Марка техники, что требуется подобрать..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Отправить заявку</button>

                    <p class="form-status" id="form-status" role="status" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </section>

</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>&copy; <?php echo date('Y'); ?> ООО «Агрофермер», Рязань. Все права защищены.</p>
        <a href="admin/login.php" class="footer-admin-link">Вход для сотрудников</a>
    </div>
</footer>

<script src="assets/js/script.js" defer></script>
</body>
</html>
