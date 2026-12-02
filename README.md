
# И354Б — Учебный портал

Учебный веб-портал группы И354Б 
БГТУ «ВОЕНМЕХ» имени Д. Ф. Устинова.

![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white)

## О проекте

Учебный портал разработан для организации учебного
процесса и централизованного доступа к информации,
необходимой студентам группы И354Б.

### Действующий сайт

https://i354b.alwaysdata.net/

## Функциональные возможности

- Интерактивное расписание занятий.
- Переключение чётной и нечётной недели.
- Каталог учебных дисциплин.
- Библиотека учебных материалов.
- Персональный планировщик дедлайнов.
- Регистрация и авторизация пользователей.
- Личный кабинет студента.
- Редактирование профиля.
- Глобальный поиск по порталу.
- Форма обратной связи.
- Административная панель.
- Адаптивный интерфейс.

## Административная панель

Администратор может:

- Управлять расписанием занятий.
- Добавлять и редактировать дисциплины.
- Загружать учебные материалы.
- Просматривать зарегистрированных пользователей.
- Обрабатывать сообщения обратной связи.

## Технологический стек

## Интерфейс проекта

### Главная страница

![Главная страница](screenshots/home.png)

### Расписание занятий

![Расписание](screenshots/schedule.png)

### Учебные дисциплины

![Предметы](screenshots/subjects.png)

### Учебные материалы

![Материалы](screenshots/materials.png)

### Планировщик дедлайнов

![Дедлайны](screenshots/deadlines.png)

### Личный кабинет

![Личный кабинет](screenshots/cabinet.png)

### Административная панель

![Административная панель](screenshots/admin.png)

---

### Frontend

- HTML5
- CSS3
- JavaScript
- Bootstrap
- SVG

### Backend

- PHP 8.4
- PDO
- JSON API
- MySQL

### Инфраструктура

- Apache
- Alwaysdata
- HTTPS
- Git и GitHub
- FileZilla
- Visual Studio Code

## Структура проекта

```text
IS354-Portal/
├── admin/       # Административная панель
├── api/         # Серверные API
├── assets/      # Изображения
├── config/      # Конфигурация приложения
├── css/         # Стили интерфейса
├── js/          # Клиентская логика
├── index.html   # Главная страница
├── cabinet.php  # Личный кабинет
├── schedule.php # Расписание
├── subjects.php # Дисциплины
├── files.php    # Учебные материалы
├── deadlines.php # Планировщик
├── login.php    # Авторизация
├── register.php # Регистрация
└── README.md
```

## Архитектура приложения

Проект построен на клиент-серверной архитектуре.

Клиентская часть отвечает за отображение интерфейса
и взаимодействие с пользователем. Серверная часть
обрабатывает запросы, проверяет права доступа
и взаимодействует с базой данных.

```mermaid
flowchart TD
    A["Пользователь"] --> B["Браузер"]
    B -->|HTTPS| C["Apache / Alwaysdata"]
    C --> D["Frontend: HTML, CSS, Bootstrap, JS"]
    C --> E["Backend: PHP 8.4"]
    D <-->|JSON API| E
    E --> F["Авторизация и сессии"]
    E --> G["Административная панель"]
    E --> H["Защищённое скачивание"]
    E -->|PDO / SQL| I[("MySQL")]
    H --> J["Хранилище документов"]
    G --> J
    G --> I
```

### Уровни архитектуры

- Presentation Layer — пользовательский интерфейс.
- Application Layer — серверная логика PHP.
- Data Access Layer — взаимодействие с БД через PDO.
- Database Layer — реляционная база данных MySQL.
- Storage Layer — хранение учебных документов.


## База данных

Основные таблицы:

- users — пользователи;
- subjects — учебные дисциплины;
- schedule — расписание;
- materials — учебные материалы;
- deadlines — персональные задания;
- feedback — обратная связь;
- auth_attempts — попытки авторизации.

### ER-диаграмма базы данных

```mermaid
erDiagram
    USERS ||--o{ DEADLINES : creates
    USERS o|--o{ FEEDBACK : sends
    SUBJECTS ||--o{ SCHEDULE : contains
    SUBJECTS ||--o{ MATERIALS : contains
    SUBJECTS o|--o{ DEADLINES : relates

    USERS {
        int id PK
        varchar name
        varchar email
        varchar password_hash
        varchar group_name
        enum role
        timestamp created_at
    }

    SUBJECTS {
        int id PK
        varchar name
        text description
    }

    SCHEDULE {
        int id PK
        int subject_id FK
        tinyint day_of_week
        enum week_type
        time start_time
        time end_time
        enum lesson_type
        varchar teacher
        varchar room
    }

    MATERIALS {
        int id PK
        int subject_id FK
        varchar name
        varchar file_path
        varchar file_type
        boolean is_external
        timestamp created_at
    }

    DEADLINES {
        int id PK
        int user_id FK
        int subject_id FK
        varchar custom_subject
        varchar title
        text description
        date due_date
        enum priority
        boolean completed
        timestamp created_at
        timestamp updated_at
    }

    FEEDBACK {
        int id PK
        int user_id FK
        varchar name
        varchar email
        text message
        enum status
        timestamp created_at
    }

    AUTH_ATTEMPTS {
        char attempt_key PK
        int attempts
        datetime expires_at
    }
```

### Связи между таблицами

| Родительская таблица | Дочерняя таблица | Тип связи |
|---|---|---|
| users | deadlines | Один ко многим |
| users | feedback | Один ко многим, необязательная |
| subjects | schedule | Один ко многим |
| subjects | materials | Один ко многим |
| subjects | deadlines | Один ко многим, необязательная |

Таблица auth_attempts используется для ограничения
количества попыток авторизации и регистрации.


## Безопасность

- Хеширование паролей.
- Подготовленные SQL-запросы через PDO.
- CSRF-защита.
- Разграничение прав доступа.
- Проверка пользовательских сессий.
- Ограничение количества попыток авторизации.
- Защищённое скачивание документов.
- Использование HTTPS.
- Исключение конфиденциальных файлов через .gitignore.


## Установка и локальный запуск

### Системные требования

- PHP 8.2 или новее.
- MySQL или MariaDB.
- Веб-сервер Apache.
- Расширения PHP: PDO, pdo_mysql, mbstring, fileinfo.
- XAMPP.
- Git.
- Visual Studio Code (рекомендуется).

### 1. Клонирование репозитория

```bash
git clone https://github.com/lissa1/IS354-Portal.git
```

Для закрытого репозитория необходимо иметь права доступа.

### 2. Подготовка веб-сервера

Разместите файлы проекта в каталоге htdocs
установленного XAMPP.

Запустите Apache и MySQL через XAMPP Control Panel.

### 3. Создание базы данных

Откройте phpMyAdmin:

http://localhost/phpmyadmin/

Создайте базу данных student_portal
с кодировкой utf8mb4_unicode_ci.

Импортируйте файл database/schema.sql.

### 4. Настройка подключения к базе данных

Скопируйте файл:

config/database.example.php

Под именем:

config/database.php

Укажите параметры подключения к своей базе данных.

### 5. Настройка регистрации

Скопируйте файл:

config/invite.example.php

Под именем:

config/invite.php

Замените стандартное значение пригласительного
кода на собственное секретное значение.

### 6. Настройка приложения

Для локального запуска проверьте параметры
в файле config/app.php.

Настройте базовый путь приложения в соответствии
с расположением проекта на веб-сервере.

### 7. Создание администратора

Зарегистрируйте первый аккаунт через форму
регистрации.

В phpMyAdmin откройте таблицу users и измените
значение поля role у своего аккаунта
с student на admin.

### 8. Подготовка учебных материалов

Создайте каталоги materials и materials/uploads.

Настройте защиту от прямого доступа к документам
и права записи для серверного приложения.

Учебные материалы добавляются через
административную панель.

### 9. Первоначальное заполнение портала

После установки база данных не содержит
пользователей, расписания и учебных материалов.

Администратор самостоятельно добавляет:

- Учебные дисциплины.
- Расписание занятий.
- Учебные документы.
- Ссылки на дополнительные ресурсы.

## Конфиденциальность

В репозиторий не включены:

- Реальные параметры подключения к базе данных.
- Секретный пригласительный код.
- Персональные данные студентов.
- Учебные документы.
- Резервные копии рабочей базы данных.

Файл database/schema.sql содержит исключительно
структуру таблиц без пользовательских записей.

## Автор

Наместникова Елизавета

БГТУ «ВОЕНМЕХ» имени Д. Ф. Устинова

Группа И354Б

Год разработки: 2026

## Статус проекта

Проект разработан и размещён на хостинге.
Продолжается совершенствование интерфейса
и функциональных возможностей.
