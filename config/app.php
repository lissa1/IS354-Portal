<?php

// ==========================================
// ОСНОВНЫЕ НАСТРОЙКИ УЧЕБНОГО ПОРТАЛА
// ==========================================

const APP_NAME = 'Учебный портал И354Б';

const APP_VERSION = '1.0.0';

const APP_ENV = 'production';
const APP_BASE_PATH = '';
const APP_DEBUG = false;

date_default_timezone_set('Europe/Moscow');

ini_set('log_errors', '1');

if (APP_DEBUG) {

    ini_set('display_errors', '1');
    error_reporting(E_ALL);

} else {

    ini_set('display_errors', '0');
    error_reporting(E_ALL);

}
