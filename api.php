<?php
// Получаем курсы валют в формате JSON.
$apiUrl = 'https://www.cbr-xml-daily.ru/daily_json.js';
$context = stream_context_create(['http' => ['timeout' => 15]]);
$jsonData = @file_get_contents($apiUrl, false, $context);
$data = $jsonData !== false ? json_decode($jsonData, true) : null;
$error = !is_array($data) || empty($data['Valute']);

function escape($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}
function money($value) {
    return number_format($value, 4, ',', ' ');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Курсы валют</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <header>
        <div class="logo">₽</div>
        <div><p class="subtitle">ВАЛЮТНЫЙ ОБЗОР</p><h1>Курсы валют</h1></div>
        <a class="refresh" href="api.php">Обновить ↻</a>
    </header>
    <?php if ($error): ?>
        <section class="error"><h2>Не удалось загрузить курсы</h2><p>Проверьте подключение к интернету и нажмите «Обновить».</p></section>
    <?php else: ?>
        <section class="info">
            <div><span>Курсы на</span><strong><?= escape(date('d.m.Y', strtotime($data['Date']))) ?></strong></div>
            <div><span>Предыдущие значения на</span><strong><?= escape(date('d.m.Y', strtotime($data['PreviousDate']))) ?></strong></div>
            <div><span>Валют в списке</span><strong><?= count($data['Valute']) ?></strong></div>
        </section>
        <section class="table-card">
            <div class="table-heading"><h2>Все валюты</h2><p>Стоимость указанного номинала в рублях</p></div>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>Код</th><th>Полное наименование</th><th>Номинал</th><th>Текущий курс, ₽</th><th>Предыдущий, ₽</th><th>Разница, ₽</th></tr></thead>
                    <tbody>
                    <?php foreach ($data['Valute'] as $currency): ?>
                        <?php
                        // Из текущего курса вычитаем предыдущий.
                        $difference = round($currency['Value'] - $currency['Previous'], 4);
                        $color = $difference > 0 ? 'up' : ($difference < 0 ? 'down' : 'same');
                        ?>
                        <tr>
                            <td><span class="code"><?= escape($currency['CharCode']) ?></span></td>
                            <td><?= escape($currency['Name']) ?></td>
                            <td><?= escape($currency['Nominal']) ?> шт.</td>
                            <td class="current"><?= money($currency['Value']) ?></td>
                            <td><?= money($currency['Previous']) ?></td>
                            <td class="<?= $color ?>"><?= $difference > 0 ? '+' : '' ?><?= money($difference) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <footer>Источник: <a href="https://www.cbr-xml-daily.ru/">cbr-xml-daily.ru</a> · Курсы ЦБ РФ · Разница = текущий курс − предыдущий</footer>
    <?php endif; ?>
</main>
</body>
</html>
