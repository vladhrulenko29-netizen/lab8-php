<?php
declare(strict_types=1);

function fetch_url(string $url, int $timeout = 4): array
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => $timeout,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $body = curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        return ['body' => is_string($body) ? $body : '', 'code' => $code, 'error' => $err];
    }

    $ctx = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => $timeout,
            'ignore_errors' => true,
        ],
    ]);
    $body = @file_get_contents($url, false, $ctx);
    return ['body' => is_string($body) ? $body : '', 'code' => ($body !== false ? 200 : 0), 'error' => $body === false ? 'HTTP request failed' : ''];
}

function collect_people(mixed $node, array &$people, string $group = ''): void
{
    if (!is_array($node)) {
        return;
    }

    $isAssoc = array_keys($node) !== range(0, count($node) - 1);

    if ($isAssoc) {
        $hasName = false;
        foreach (['name', 'fullname', 'full_name', 'first_name', 'firstname', 'surname', 'lastname', 'title', 'імʼя', 'імя', 'піб'] as $k) {
            if (array_key_exists($k, $node) && !is_array($node[$k])) {
                $hasName = true;
                break;
            }
        }
        if ($hasName) {
            $row = $node;
            if ($group !== '' && !isset($row['group'])) {
                $row['group'] = $group;
            }
            $people[] = $row;
            return;
        }

        foreach ($node as $key => $val) {
            if (is_array($val)) {
                collect_people($val, $people, is_string($key) ? $key : $group);
            }
        }
    } else {
        foreach ($node as $item) {
            if (is_array($item)) {
                collect_people($item, $people, $group);
            }
        }
    }
}

$urls = [
    ['label' => 'p@ssw0rd', 'url' => 'http://lab.vntu.org/api-server/lab8.php?user=student&pass=' . urlencode('p@ssw0rd')],
    ['label' => 'p@ssword', 'url' => 'http://lab.vntu.org/api-server/lab8.php?user=student&pass=' . urlencode('p@ssword')],
];

$data = null;
$sourceMessage = '';
$isFallback = false;

foreach ($urls as $attempt) {
    $res = fetch_url($attempt['url'], 4);
    if ($res['code'] >= 200 && $res['code'] < 300 && $res['body'] !== '') {
        $decoded = json_decode($res['body'], true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $data = $decoded;
            $sourceMessage = 'Дані отримано з зовнішнього REST API (пароль: ' . $attempt['label'] . ').';
            break;
        }
    }
}

if ($data === null) {
    $isFallback = true;
    $localFile = __DIR__ . '/fixture_people.json';
    $localRaw = is_file($localFile) ? (string)file_get_contents($localFile) : '{}';
    $decoded = json_decode($localRaw, true);
    $data = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) ? $decoded : [];
    $sourceMessage = 'Зовнішній API http://lab.vntu.org/api-server/lab8.php недоступний або повернув помилку (наприклад, 502). Показано локальні тестові дані з fixture_people.json.';
}

$people = [];
collect_people($data, $people);

$columns = [];
foreach ($people as $person) {
    foreach (array_keys($person) as $col) {
        if (!in_array($col, $columns, true)) {
            $columns[] = $col;
        }
    }
}

$pageTitle = 'REST API — Лабораторна робота №8';
require __DIR__ . '/templates/header.php';
?>
<main class="container">
    <h1>Отримання та вивід JSON з REST API</h1>
    <p class="<?= $isFallback ? 'notice notice-warn' : 'notice notice-ok' ?>">
        <?= htmlspecialchars($sourceMessage, ENT_QUOTES, 'UTF-8') ?>
    </p>
    <p>Усього записів у об'єднаному масиві: <strong><?= count($people) ?></strong></p>

    <?php if (empty($people)): ?>
        <p>Записів про людей не знайдено.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <?php foreach ($columns as $col): ?>
                            <th><?= htmlspecialchars((string)$col, ENT_QUOTES, 'UTF-8') ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($people as $i => $person): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <?php foreach ($columns as $col): ?>
                                <?php
                                $val = $person[$col] ?? '';
                                if (is_array($val)) {
                                    $val = json_encode($val, JSON_UNESCAPED_UNICODE);
                                } elseif (is_bool($val)) {
                                    $val = $val ? 'true' : 'false';
                                }
                                ?>
                                <td><?= htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8') ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/templates/footer.php'; ?>