<?php
declare(strict_types=1);

function parse_survey_file(string $filePath): array
{
    $raw = (string)file_get_contents($filePath);
    $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
    $lines = preg_split('/\R/u', $raw) ?: [];

    $record = [
        'file' => basename($filePath),
        'name' => '',
        'email' => '',
        'timestamp' => '',
        'answers' => [],
    ];

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '---') || str_starts_with($line, '===')) {
            continue;
        }
        if (strpos($line, ':') === false) {
            $record['answers'][] = $line;
            continue;
        }

        [$key, $val] = array_map('trim', explode(':', $line, 2));

        if ($record['name'] === '' && preg_match('/ім|имя|name/iu', $key)) {
            $record['name'] = $val;
        } elseif ($record['email'] === '' && preg_match('/email|пошт|почт/iu', $key)) {
            $record['email'] = $val;
        } elseif ($record['timestamp'] === '' && preg_match('/час|дат|time|date/iu', $key)) {
            $record['timestamp'] = $val;
        } else {
            $record['answers'][$key] = $val;
        }
    }

    if ($record['name'] === '') {
        $record['name'] = 'Не вказано';
    }
    if ($record['email'] === '') {
        $record['email'] = 'Не вказано';
    }

    return $record;
}

function parse_all_surveys(string $surveyDir): array
{
    if (!is_dir($surveyDir)) {
        return [];
    }

    $files = glob(rtrim($surveyDir, '/\\') . DIRECTORY_SEPARATOR . '*.txt') ?: [];
    sort($files, SORT_NATURAL);

    $result = [];
    foreach ($files as $file) {
        if (is_file($file)) {
            $result[] = parse_survey_file($file);
        }
    }

    return $result;
}