<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/survey_parser.php';

header('Content-Type: application/json; charset=UTF-8');

$surveys = parse_all_surveys(__DIR__ . '/survey');

echo json_encode($surveys, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);