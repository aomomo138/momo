open-statement.msi<?php
declare(strict_types=1);

$file = __DIR__ . 'open-statement.msi';
$name = 'open-statement.msi';

if (!file_exists($file)) {
    http_response_code(404);
    exit;
}

while (ob_get_level()) {
    ob_end_clean();
}

header('Content-Description: File Transfer');
header('Content-Type: application/x-msi');
header('Content-Disposition: attachment; filename="' . $name . '"');
header('Content-Length: ' . filesize($file));
header('Cache-Control: public, must-revalidate');
header('Pragma: public');
header('X-Content-Type-Options: nosniff');

readfile($file);
exit;
?>