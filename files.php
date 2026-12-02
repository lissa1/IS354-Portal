<?php
require_once __DIR__ . '/config/auth.php';
?>

<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="Учебный портал группы И354Б"><title>И354Б — Файлы</title><link rel="stylesheet" href="css/bootstrap.min.css"><link rel="stylesheet" href="css/style.css"></head><body><header class="site-header sticky-top">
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
</header><main class="container-xxl px-3 px-lg-4 py-4 py-lg-5"><section><div class="page-title mb-4"><div class="eyebrow">Учебные материалы</div><h1 class="fw-bold mb-1">Каталог файлов</h1><p class="text-secondary mb-0">Все учебные материалы группы И354Б. Найдите нужный документ по названию или дисциплине, откройте его или скачайте на свое устройство.</p></div><div class="card border-0 shadow-sm p-3 mb-3"><div class="row g-3 align-items-end"><div class="col-lg-8"><label class="form-label fw-semibold" for="fileSearch">Поиск по каталогу</label><input id="fileSearch" class="form-control" type="search" placeholder="Например: лабораторная или MATLAB"></div><div class="col-lg-4"><div class="small text-secondary" id="fileCount"></div></div></div><div class="mt-3"><div class="fw-semibold mb-2">Категории</div><div id="fileCategories" class="d-flex flex-wrap gap-2"></div></div></div><div id="fileList" class="file-list"></div></section></main><footer class="site-footer">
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
<script src="js/app.js"></script></body></html>