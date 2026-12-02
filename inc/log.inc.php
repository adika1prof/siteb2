<?php
// Текущая временная метка
$dt = time();

// Запрошенная страница
$page = $_SERVER['REQUEST_URI'];

// Откуда пришёл пользователь
$ref = $_SERVER['HTTP_REFERER'] ?? '';

// Строка журнала: значения через разделитель | и перевод строки в конце
$path = "$dt|$page|$ref\n";

// Запись в файл журнала в папке log
file_put_contents('log/' . PATH_LOG, $path, FILE_APPEND | LOCK_EX);
