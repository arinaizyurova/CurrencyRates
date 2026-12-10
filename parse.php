<?php
$url = 'https://quotes.toscrape.com/';

// создаем контекст с отключённой проверкой SSL
$context = stream_context_create([
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
    ]
]);

$html = file_get_contents($url, false, $context);

if ($html === false) {
    exit('Не удалось загрузить страницу');
}

$doc = new DOMDocument();
@$doc->loadHTML($html, LIBXML_NOERROR);
$xpath = new DOMXPath($doc);

$quotes = $xpath->query('//div[@class="quote"]');

echo "<h1>Цитаты с сайта quotes.toscrape.com</h1>";
echo "<ul>";

foreach ($quotes as $quote) {
    $text = $xpath->query('.//span[@class="text"]', $quote);
    $textValue = $text->length > 0 ? $text->item(0)->nodeValue : '';
    
    $author = $xpath->query('.//small[@class="author"]', $quote);
    $authorValue = $author->length > 0 ? $author->item(0)->nodeValue : '';
    
    echo "<li><strong>" . htmlspecialchars($textValue) . "</strong> — " . htmlspecialchars($authorValue) . "</li>";
}

echo "</ul>";
?>

