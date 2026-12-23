<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/survey_parser.php';

function fetch_local_json(string $url, int $timeout = 2): ?array
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => $timeout,
            CURLOPT_TIMEOUT => $timeout,
        ]);
        $body = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if (is_string($body) && $code >= 200 && $code < 300) {
            $decoded = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }
        return null;
    }

    $ctx = stream_context_create(['http' => ['timeout' => $timeout, 'ignore_errors' => true]]);
    $body = @file_get_contents($url, false, $ctx);
    if (is_string($body) && $body !== '') {
        $decoded = json_decode($body, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
    }
    return null;
}

$jsonUrl = 'http://localhost:8000/json.php';
$surveys = fetch_local_json($jsonUrl, 2);
$modeNote = 'Дані успішно отримано по HTTP з ' . $jsonUrl . '.';

if ($surveys === null) {
    $surveys = parse_all_surveys(__DIR__ . '/survey');
    $modeNote = 'Вбудований сервер php -S однопоточний, тому HTTP-запит до самого себе (' . $jsonUrl . ') завершено за таймаутом. Дані прочитано напряму через includes/survey_parser.php (для тесту чистого HTTP-запиту можна запустити json.php на другому порті).';
}

$pageTitle = 'Перегляд анкет із JSON — ЛР8';
require __DIR__ . '/templates/header.php';
?>
<main class="container">
    <h1>Перегляд анкет із JSON (preview.php)</h1>
    <p class="notice"><?= htmlspecialchars($modeNote, ENT_QUOTES, 'UTF-8') ?></p>
    <p>Знайдено анкет: <strong><?= count($surveys) ?></strong> | <a href="json.php" target="_blank">Відкрити сирий JSON (json.php)</a></p>

    <?php if (empty($surveys)): ?>
        <p>У папці <code>survey/</code> поки немає текстових анкет.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Файл</th>
                        <th>Ім'я</th>
                        <th>Email</th>
                        <th>Час</th>
                        <th>Відповіді</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($surveys as $i => $item): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars((string)($item['file'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)($item['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)($item['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)($item['timestamp'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if (!empty($item['answers']) && is_array($item['answers'])): ?>
                                    <?php foreach ($item['answers'] as $q => $a): ?>
                                        <div>
                                            <?php if (is_string($q)): ?>
                                                <strong><?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>:</strong>
                                            <?php endif; ?>
                                            <?= htmlspecialchars((string)$a, ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/templates/footer.php'; ?>