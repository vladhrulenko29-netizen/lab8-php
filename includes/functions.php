<?php
require_once __DIR__ . '/config.php';

function saveSurveyResponse(array $data): ?string {
    if (!is_dir(SURVEY_DIR)) {
        mkdir(SURVEY_DIR, 0777, true);
    }
    $timestamp = date('Y-m-d_H-i-s');
    $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '', strtolower($data['name'] ?? 'user'));
    $filename = "survey_{$timestamp}_" . substr($safeName ?: 'user', 0, 15) . ".json";
    $record = [
        'submitted_at' => date('d.m.Y H:i:s'),
        'name'         => trim($data['name'] ?? ''),
        'email'        => trim($data['email'] ?? ''),
        'answers'      => [
            'language'   => $data['q_language'] ?? '',
            'experience' => $data['q_experience'] ?? '',
            'framework'  => $data['q_framework'] ?? '',
            'goal'       => trim($data['q_goal'] ?? ''),
        ]
    ];
    if (file_put_contents(SURVEY_DIR . $filename, json_encode($record, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false) {
        return $record['submitted_at'];
    }
    return null;
}

function getAllSurveys(): array {
    $surveys = [];
    $files = glob(SURVEY_DIR . '*.json') ?: [];
    rsort($files);
    foreach ($files as $file) {
        $decoded = json_decode(file_get_contents($file), true);
        if (is_array($decoded)) {
            $decoded['filename'] = basename($file);
            $surveys[] = $decoded;
        }
    }
    return $surveys;
}

function deleteSurvey(string $filename): bool {
    $path = SURVEY_DIR . basename($filename);
    if (is_file($path) && pathinfo($path, PATHINFO_EXTENSION) === 'json') {
        return unlink($path);
    }
    return false;
}
