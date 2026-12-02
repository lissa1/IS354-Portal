<?php

require_once __DIR__ . '/config/auth.php';

function h($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="Учебный портал группы И354Б"><title>И354Б — Личный кабинет</title><link rel="stylesheet" href="css/bootstrap.min.css"><link rel="stylesheet" href="css/style.css"></head><body><header class="site-header sticky-top">
  <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm" aria-label="Основная навигация">
    <div class="container-xxl px-3 px-lg-4">
      <a class="navbar-brand portal-logo d-flex align-items-center gap-2" href="index.html" aria-label="Учебный портал И354Б">
        <img src="assets/logo.png" alt="Герб БГТУ «ВОЕНМЕХ» имени Д. Ф. Устинова" class="portal-logo-image">
        <span>И354<span>Б</span></span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Открыть меню"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav me-lg-3 mb-2 mb-lg-0 nav-pages">
          <li class="nav-item"><a class="nav-link" href="index.html" data-page-link>Главная</a></li>
          <li class="nav-item"><a class="nav-link" href="schedule.php" data-page-link>Расписание</a></li>
          <li class="nav-item"><a class="nav-link" href="subjects.php" data-page-link>Предметы</a></li>
          <li class="nav-item"><a class="nav-link" href="files.php" data-page-link>Файлы</a></li>
          <li class="nav-item"><a class="nav-link" href="deadlines.php" data-page-link>Дедлайны</a></li>
          <li class="nav-item"><a class="nav-link" href="cabinet.php" data-page-link>Личный кабинет</a></li>
        </ul>
        <form class="site-search ms-lg-auto" role="search" action="files.php" method="get">
          <label class="visually-hidden" for="globalSearch">Поиск по сайту</label>
          <div class="input-group"><span class="input-group-text bg-white" aria-hidden="true">⌕</span><input id="globalSearch" name="q" class="form-control" type="search" autocomplete="off" placeholder="Поиск по предметам, файлам и расписанию"></div>
          <div id="globalResults" class="search-results" aria-live="polite"></div>
        </form>
      </div>
    </div>
  </nav>
</header>

<main class="container-xxl px-3 px-lg-4 py-4 py-lg-5">

    <section class="profile-hero mb-4">

        <div class="profile-avatar">
            <?= h(mb_strtoupper(
                mb_substr($currentUser['name'], 0, 1)
            )) ?>
        </div>

        <div class="profile-intro">

            <div class="eyebrow">
                Личный кабинет
            </div>

            <h1>
                <?= h($currentUser['name']) ?>
            </h1>

            <p class="mb-0">
                Группа <?= h($currentUser['group_name']) ?>
                ·
                <?= $currentUser['role'] === 'admin'
                    ? 'Администратор'
                    : 'Студент' ?>
            </p>

        </div>

        <form method="POST" action="logout.php">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= h($_SESSION['csrf_token']) ?>">

            <button type="submit"
                    class="btn btn-outline-light">
                Выйти из аккаунта
            </button>

        </form>

    </section>

    <div class="row g-4">

        <!-- Профиль -->

        <div class="col-lg-6">

            <article class="dashboard-panel h-100">

                <h2 class="dashboard-heading">
                    Мой профиль
                </h2>

                <div class="profile-field">

                    <span>Имя и фамилия</span>

                    <strong>
                        <?= h($currentUser['name']) ?>
                    </strong>

                </div>

                <div class="profile-field">

                    <span>Электронная почта</span>

                    <strong>
                        <?= h($currentUser['email']) ?>
                    </strong>

                </div>

                <div class="profile-field">

                    <span>Учебная группа</span>

                    <strong>
                        <?= h($currentUser['group_name']) ?>
                    </strong>

                </div>

                <div class="profile-field">

                    <span>Дата регистрации</span>

                    <strong>
                        <?= h(date(
                            'd.m.Y',
                            strtotime($currentUser['created_at'])
                        )) ?>
                    </strong>

                </div>

                <div class="alert alert-success mt-3 mb-0">

                    Вы вошли в свой аккаунт.

                </div>

<a href="profile.php"
   class="btn btn-outline-primary w-100 mt-3">

    ✎ Редактировать профиль

</a>

<?php if ($currentUser['role'] === 'admin'): ?>

    <a href="admin/index.php"
       class="btn btn-primary w-100 mt-3">

        ⚙ Панель администратора

    </a>

<?php endif; ?>


            </article>

        </div>

        <!-- Учебные инструменты -->

        <div class="col-lg-6">

            <article class="dashboard-panel h-100">

                <h2 class="dashboard-heading">
                    Учебные инструменты
                </h2>

                <div class="profile-tools">

                    <a href="deadlines.php"
                       class="profile-tool">

                        

<svg class="cabinet-svg-icon" viewBox="0 0 24 24"
     fill="none" stroke="currentColor"
     stroke-width="1.7" stroke-linecap="round"
     stroke-linejoin="round" aria-hidden="true">
    <rect x="8" y="2" width="8" height="4" rx="1"/>
    <path d="M16 4h3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h3"/>
    <path d="M8 10h8M8 14h8M8 18h5"/>
</svg>


                        <div>
                            <strong>Мои дедлайны</strong>
                            <small>Управление заданиями</small>
                        </div>

                    </a>

                    <a href="schedule.php"
                       class="profile-tool">

                        
<svg class="cabinet-svg-icon" viewBox="0 0 24 24"
     fill="none" stroke="currentColor"
     stroke-width="1.7" stroke-linecap="round"
     stroke-linejoin="round" aria-hidden="true">
    <rect x="3" y="5" width="18" height="16" rx="2"/>
    <path d="M16 3v4M8 3v4M3 10h18"/>
    <path d="M8 14h2M14 14h2M8 17h2M14 17h2"/>
</svg>


                        <div>
                            <strong>Расписание</strong>
                            <small>Учебные занятия</small>
                        </div>

                    </a>

                    <a href="files.php"
                       class="profile-tool">

                        
<svg class="cabinet-svg-icon" viewBox="0 0 24 24"
     fill="none" stroke="currentColor"
     stroke-width="1.7" stroke-linecap="round"
     stroke-linejoin="round" aria-hidden="true">
    <path d="M3 19V5a2 2 0 0 1 2-2h4l3 3h7a2 2 0 0 1 2 2v2"/>
    <path d="M3 19l3-9h16l-3 9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
</svg>


                        <div>
                            <strong>Учебные материалы</strong>
                            <small>Документы и пособия</small>
                        </div>

                    </a>

                </div>

            </article>

        </div>

        <!-- Обратная связь -->

        <div class="col-lg-6">

            <article class="dashboard-panel h-100">

                <h2 class="dashboard-heading">
                    Обратная связь
                </h2>

                <p class="text-secondary">
                    Есть предложения по улучшению портала?
                    Оставьте сообщение.
                </p>

                
<form id="feedbackSqlForm" novalidate>

    <input type="hidden"
           id="feedbackCsrf"
           value="<?= h($_SESSION['csrf_token']) ?>">


                    <div class="mb-3">

                        <label for="fbName"
                               class="form-label">
                            Имя
                        </label>

                        <input id="fbName"
                               class="form-control"
                               value="<?= h($currentUser['name']) ?>"
                               readonly>

                        <div id="fbNameErr"
                             class="invalid-feedback"></div>

                    </div>

                    <div class="mb-3">

                        <label for="fbEmail"
                               class="form-label">
                            Электронная почта
                        </label>

                        <input id="fbEmail"
                               class="form-control"
                               type="email"
                               value="<?= h($currentUser['email']) ?>"
                               readonly>

                        <div id="fbEmailErr"
                             class="invalid-feedback"></div>

                    </div>

                    <div class="mb-3">

                        <label for="fbText"
                               class="form-label">
                            Сообщение
                        </label>

                        <textarea id="fbText"
                                  class="form-control"
                                  rows="4"
                                  maxlength="2000"></textarea>

                        <div id="fbTextErr"
                             class="invalid-feedback"></div>

                    </div>

                    <button class="btn btn-primary"
                            type="submit">
                        Отправить сообщение
                    </button>

                    <div id="fbResult"
                         class="small mt-3"
                         aria-live="polite"></div>

                </form>

            </article>

        </div>

        <!-- Карта университета -->

        <div class="col-lg-6">

            <article class="dashboard-panel h-100">

                <h2 class="dashboard-heading">
                    БГТУ «ВОЕНМЕХ»
                </h2>

                <p class="text-secondary">
                    Санкт-Петербург,
                    1-я Красноармейская улица, дом 1.
                </p>

                <p id="mapStatus"
                   class="small text-secondary"></p>

                <iframe id="yandexMap"
                        class="yandex-map"
                        title="Карта университета"
                        src="https://yandex.ru/map-widget/v1/?text=Санкт-Петербург%2C%201-я%20Красноармейская%2C%201&amp;z=16"
                        loading="lazy">
                </iframe>

            </article>

        </div>

    </div>

</main>

<footer class="site-footer">
  <div class="container-xxl px-3 px-lg-4">
    <div class="row g-4">
      <div class="col-lg-5 col-md-6">
        <div class="footer-brand">Наместникова Лиза · И354Б</div>
        <p class="footer-text mb-2">Учебный портал группы И354Б.</p>
        <p class="footer-text mb-0">Контактная информация для связи по вопросам сайта и учебных материалов.</p>
      </div>
      <div class="col-sm-6 col-lg-4">
        <div class="footer-title">Контакты</div>
        <div class="footer-links">
          <a href="mailto:e-namestnikova@inbox.ru">e-namestnikova@inbox.ru</a>
          <a href="https://vk.ru/lizanamestnikova" target="_blank" rel="noopener noreferrer">ВКонтакте</a>
          <a href="https://t.me/lissa_aftg" target="_blank" rel="noopener noreferrer">Telegram: @lissa_aftg</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">© 2026 · Наместникова Лиза · группа И354Б</div>
  </div>
</footer><script src="js/bootstrap.bundle.min.js"></script><script src="js/schedule-api.js"></script>
<script src="js/materials-api.js"></script>
<script src="js/app.js"></script><script src="js/feedback.js"></script></body></html>