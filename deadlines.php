<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="Дедлайны группы И354Б"><title>И354Б — Дедлайны</title><link rel="stylesheet" href="css/bootstrap.min.css"><link rel="stylesheet" href="css/style.css"></head><body><header class="site-header sticky-top">
  <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm" aria-label="Основная навигация"><div class="container-xxl px-3 px-lg-4"><a class="navbar-brand portal-logo d-flex align-items-center gap-2" href="index.html" aria-label="Учебный портал И354Б"><img src="assets/logo.png" alt="Герб БГТУ «ВОЕНМЕХ» имени Д. Ф. Устинова" class="portal-logo-image"><span>И354<span>Б</span></span></a><button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Открыть меню"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav me-lg-3 mb-2 mb-lg-0 nav-pages"><li class="nav-item"><a class="nav-link" href="index.html">Главная</a></li><li class="nav-item"><a class="nav-link" href="schedule.php">Расписание</a></li><li class="nav-item"><a class="nav-link" href="subjects.php">Предметы</a></li><li class="nav-item"><a class="nav-link" href="files.php">Файлы</a></li><li class="nav-item"><a class="nav-link active" href="deadlines.php" aria-current="page">Дедлайны</a></li><li class="nav-item"><a class="nav-link" href="cabinet.php">Личный кабинет</a></li></ul><form class="site-search ms-lg-auto" role="search" action="files.php" method="get"><label class="visually-hidden" for="globalSearch">Поиск по сайту</label><div class="input-group"><span class="input-group-text bg-white" aria-hidden="true">⌕</span><input id="globalSearch" name="q" class="form-control" type="search" autocomplete="off" placeholder="Поиск по предметам, файлам и расписанию"></div><div id="globalResults" class="search-results" aria-live="polite"></div></form></div></div></nav></header>

<main class="container-xxl px-3 px-lg-4 py-4 py-lg-5">

    <section class="page-title mb-4">
        <div class="eyebrow">Учебные задачи</div>
        <h1 class="fw-bold mb-2">Мои дедлайны</h1>
        <p class="text-secondary">
            Планируйте задания, отслеживайте сроки
            и контролируйте учебную нагрузку.
        </p>
    </section>

    <!-- Статистика -->

    <section class="deadline-stats mb-4">

        <div class="deadline-stat">
            <span>Всего заданий</span>
            <strong id="deadlineTotal">0</strong>
        </div>

        <div class="deadline-stat">
            <span>В работе</span>
            <strong id="deadlinePending">0</strong>
        </div>

        <div class="deadline-stat">
            <span>Выполнено</span>
            <strong id="deadlineCompleted">0</strong>
        </div>

        <div class="deadline-stat">
            <span>Просрочено</span>
            <strong id="deadlineOverdue">0</strong>
        </div>

    </section>

    <!-- Прогресс -->

    <section class="dashboard-panel mb-4">

        <div class="d-flex justify-content-between
                    align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0">
                Прогресс выполнения
            </h2>
            <strong id="deadlinePercent">0%</strong>
        </div>

        <div class="deadline-progress">
            <div id="deadlineProgressBar"></div>
        </div>

    </section>

    <div class="row g-4">

        <!-- Форма добавления -->

        <div class="col-lg-4">

            <article class="dashboard-panel">

                <h2 class="dashboard-heading"
                    id="deadlineFormHeading">
                    Добавить задание
                </h2>

                <form id="deadlineForm" novalidate>

                    <div class="mb-3">
                        <label class="form-label"
                               for="deadlineTitle">
                            Название задания
                        </label>

                        <input id="deadlineTitle"
                               class="form-control"
                               type="text"
                               maxlength="255"
                               placeholder="Например: сдать лабораторную">

                        <div id="deadlineTitleErr"
                             class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"
                               for="deadlineDate">
                            Срок выполнения
                        </label>

                        <input id="deadlineDate"
                               class="form-control"
                               type="date">

                        <div id="deadlineDateErr"
                             class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"
                               for="deadlineSubject">
                            Дисциплина
                        </label>

                        <select id="deadlineSubject"
                                class="form-select">
                            <option value="">
                                Выберите дисциплину
                            </option>
                        </select>

                        <div id="deadlineSubjectErr"
                             class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3 d-none"
                         id="deadlineOtherWrap">

                        <label class="form-label"
                               for="deadlineOther">
                            Другая дисциплина
                        </label>

                        <input id="deadlineOther"
                               class="form-control"
                               maxlength="150"
                               type="text">

                        <div id="deadlineOtherErr"
                             class="invalid-feedback"></div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label"
                               for="deadlinePriority">
                            Приоритет
                        </label>

                        <select id="deadlinePriority"
                                class="form-select">

                            <option value="low">
                                Низкий
                            </option>

                            <option value="medium" selected>
                                Средний
                            </option>

                            <option value="high">
                                Высокий
                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label"
                               for="deadlineDescription">
                            Примечание
                        </label>

                        <textarea id="deadlineDescription"
                                  class="form-control"
                                  rows="3"
                                  maxlength="2000"
                                  placeholder="Дополнительная информация"></textarea>

                    </div>

                    <button class="btn btn-primary w-100"
                            id="deadlineSubmitBtn"
                            type="submit">
                        + Добавить задание
                    </button>

                    <button class="btn btn-outline-secondary
                                   w-100 mt-2 d-none"
                            id="cancelDeadlineEdit"
                            type="button">
                        Отменить редактирование
                    </button>

                    <div id="deadlineResult"
                         class="small mt-3"
                         aria-live="polite"></div>

                </form>

            </article>
        </div>

        <!-- Список заданий -->

        <div class="col-lg-8">

            <article class="dashboard-panel h-100">

                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2 mb-3">

                    <h2 class="dashboard-heading mb-0">
                        Список заданий
                    </h2>

                    <button id="clearDeadlinesBtn"
                            class="btn btn-sm btn-outline-danger"
                            type="button">
                        Очистить список
                    </button>

                </div>

                <div class="deadline-filters mb-4"
                     id="deadlineFilters">

                    <button type="button"
                            class="btn btn-primary"
                            data-status="all">
                        Все
                    </button>

                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-status="pending">
                        В работе
                    </button>

                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-status="completed">
                        Выполненные
                    </button>

                    <button type="button"
                            class="btn btn-outline-secondary"
                            data-status="overdue">
                        Просроченные
                    </button>

                </div>

                <div id="deadlinesList"
                     class="deadline-list"></div>

            </article>

        </div>

    </div>

</main>

  <footer class="site-footer"><div class="container-xxl px-3 px-lg-4"><div class="row g-4"><div class="col-lg-5 col-md-6"><div class="footer-brand">Наместникова Лиза · И354Б</div><p class="footer-text mb-2">Учебный портал группы И354Б.</p><p class="footer-text mb-0">Контактная информация для связи по вопросам сайта и учебных материалов.</p></div><div class="col-sm-6 col-lg-4"><div class="footer-title">Контакты</div><div class="footer-links"><a href="mailto:e-namestnikova@inbox.ru">e-namestnikova@inbox.ru</a><a href="https://vk.ru/lizanamestnikova" target="_blank" rel="noopener noreferrer">ВКонтакте</a><a href="https://t.me/lissa_aftg" target="_blank" rel="noopener noreferrer">Telegram: @lissa_aftg</a></div></div></div><div class="footer-bottom">© 2026 · Наместникова Лиза · группа И354Б</div></div></footer>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/api.js"></script>
<script src="js/schedule-api.js"></script>
<script src="js/materials-api.js"></script>
<script src="js/app.js"></script>

</body></html>