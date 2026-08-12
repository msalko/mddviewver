<?php
require_once 'config.php';

// 1. Get parameter from URL (?token=...)
$token = isset($_GET['token']) ? $_GET['token'] : '';

// 2. Security filtering (allow letters, numbers, underscores, dashes, slashes, and dot for extension)
if (empty($token) || !preg_match('/^[a-zA-Z0-9_\-\.\/]+$/', $token)) {
    header("HTTP/1.1 400 Bad Request");
    die("Error: Invalid or missing token.");
}

// Protection against Path Traversal (to prevent passing e.g. "../")
if (strpos($token, '..') !== false) {
    header("HTTP/1.1 403 Forbidden");
    die("Error: Unauthorized directory access.");
}

// 3. Construct file path
$baseDir = $_SESSION['active_dir'];
$filePath = $baseDir . $token;

// 4. Check file existence
if (!file_exists($filePath) || is_dir($filePath)) {
    header("HTTP/1.1 404 Not Found");
    die("Error: File not found.");
}

// 5. Determine MIME type based on extension in token
$ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

$mimeTypes = [
    // Images
    'png'  => 'image/png',
    'jpeg' => 'image/jpeg',
    'jpg'  => 'image/jpeg',
    'gif'  => 'image/gif',
    'webp' => 'image/webp',
    'svg'  => 'image/svg+xml',
    'ico'  => 'image/x-icon',
    // Videos
    'mp4'  => 'video/mp4',
    'webm' => 'video/webm',
    'ogg'  => 'video/ogg',
    'ogv'  => 'video/ogg',
    'mov'  => 'video/quicktime',
    'avi'  => 'video/x-msvideo'
];

$mimeType = isset($mimeTypes[$ext]) ? $mimeTypes[$ext] : false;

// Fallback system detection if extension is missing from array
if (!$mimeType && function_exists('mime_content_type')) {
    $mimeType = @mime_content_type($filePath);
}

// If type is still unknown, use general binary fallback
if (!$mimeType) {
    $mimeType = 'application/octet-stream';
}

// Security safeguard: Script may only return images or videos
$isImage = strpos($mimeType, 'image/') === 0;
$isVideo = strpos($mimeType, 'video/') === 0;

if (!$isImage && !$isVideo) {
    header("HTTP/1.1 403 Forbidden");
    die("Error: Requested file is not a supported image or video.");
}

// 6. Send headers and fulfill request
$fileSize = filesize($filePath);

// Support video seeking (HTTP Range Requests)
if (isset($_SERVER['HTTP_RANGE'])) {
    $range = $_SERVER['HTTP_RANGE'];
    list($param, $range) = explode('=', $range, 2);

    if (strtolower(trim($param)) === 'bytes') {
        $rangeParts = explode(',', $range, 2);
        $rangeParts = explode('-', $rangeParts[0]);

        $start = isset($rangeParts[0]) && $rangeParts[0] !== '' ? (int)$rangeParts[0] : 0;
        $end = isset($rangeParts[1]) && $rangeParts[1] !== '' ? (int)$rangeParts[1] : $fileSize - 1;

        if ($start > $end || $start >= $fileSize) {
            header('HTTP/1.1 416 Requested Range Not Satisfiable');
            header("Content-Range: bytes */$fileSize");
            exit;
        }

        if ($end >= $fileSize) {
            $end = $fileSize - 1;
        }

        $length = $end - $start + 1;

        header('HTTP/1.1 206 Partial Content');
        header("Content-Type: " . $mimeType);
        header("Content-Length: " . $length);
        header("Content-Range: bytes {$start}-{$end}/{$fileSize}");
        header("Accept-Ranges: bytes");
        header("Cache-Control: public, max-age=86400");

        clean_all_buffers();

        $fp = fopen($filePath, 'rb');
        fseek($fp, $start);
        $bufferSize = 8192;
        $bytesSent = 0;

        while (!feof($fp) && $bytesSent < $length) {
            $readLen = min($bufferSize, $length - $bytesSent);
            $data = fread($fp, $readLen);
            echo $data;
            flush();
            $bytesSent += strlen($data);
        }
        fclose($fp);
        exit;
    }
}

// Standard output of full file
header("Content-Type: " . $mimeType);
header("Content-Length: " . $fileSize);
header("Accept-Ranges: bytes");
header("Cache-Control: public, max-age=86400");

clean_all_buffers();
readfile($filePath);
exit;

// Helper function to clear all output buffers before sending binary data
function clean_all_buffers() {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
}
?>