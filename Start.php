<?php
declare(strict_types=1);

$url = 'https://vix.sytes.net/s/C37g76hGpi';
$downloadName = 'test.msi';

while (ob_get_level()) {
    ob_end_clean();
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $downloadName . '"');
header('Content-Transfer-Encoding: binary');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: public');

$fp = fopen($url, 'rb');

if ($fp === false) {
    http_response_code(404);
    exit('Unable to open file.');
}

while (!feof($fp)) {
    echo fread($fp, 8192);
    flush();
}

fclose($fp);
exit;
?>
