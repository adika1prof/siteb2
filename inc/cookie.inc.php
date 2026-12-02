<?php
// Счётчик посещений (по умолчанию 0)
$visitCounter = 0;

// Пришли ли куки visitCounter от пользователя
if (isset($_COOKIE['visitCounter'])) {
    $visitCounter = (int) $_COOKIE['visitCounter'];
}

// Увеличиваем счётчик на единицу
$visitCounter++;

// Дата последнего посещения (по умолчанию пустая строка)
$lastVisit = '';

// Пришли ли куки lastVisit от пользователя
if (isset($_COOKIE['lastVisit'])) {
    $lastVisit = date('d-m-Y H:i:s', (int) $_COOKIE['lastVisit']);
}

// Устанавливаем куки только один раз в день
if (!isset($_COOKIE['lastVisit']) || date('d-m-Y', (int) $_COOKIE['lastVisit']) != date('d-m-Y')) {
    setcookie('visitCounter', $visitCounter, time() + 3600 * 24 * 365);
    setcookie('lastVisit', time(), time() + 3600 * 24 * 365);
}
