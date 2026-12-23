<?php
header('Content-Type: application/json; charset=UTF-8');

$url = 'http://lab.vntu.org/api-server/lab7.php';
$res = false;

if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 6);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($res !== false && $code >= 200 && $code < 300) {
        echo $res;
        exit;
    }
}

$ctx = stream_context_create(['http' => ['timeout' => 6, 'method' => 'GET']]);
$res = @file_get_contents($url, false, $ctx);
if ($res !== false) {
    echo $res;
    exit;
}

// Запасні українські дані, коли http://lab.vntu.org/api-server/lab7.php повертає 502
$fallback = [
    ['name' => 'Йосип Дранний', 'affiliation' => 'Запорозька Січ', 'rank' => 'Осавул'],
    ['name' => 'Влад Ушко', 'affiliation' => 'ФІІТА ВНТУ', 'rank' => 'Староста курсу'],
    ['name' => 'Денис Коваленко', 'affiliation' => 'Козацька Варта', 'rank' => 'Хорунжий'],
    ['name' => 'Тарас Бойко', 'affiliation' => 'ФІІТА ВНТУ', 'rank' => 'Розробник'],
    ['name' => 'Оксана Мельник', 'affiliation' => 'Запорозька Січ', 'rank' => 'Писар'],
    ['name' => 'Богдан Савченко', 'affiliation' => 'Козацька Варта', 'rank' => 'Сотник'],
    ['name' => 'Іван Шевчук', 'affiliation' => 'Вінницький полк', 'rank' => 'Отаман'],
];
echo json_encode($fallback, JSON_UNESCAPED_UNICODE);