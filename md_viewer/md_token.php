<?php
require_once 'config.php';

// 1. Get parameter from URL (?token=...)
$token = isset($_GET['token']) ? $_GET['token'] : '';

// 2. Security filtering (allow only letters, numbers, underscores, and slashes)
if (empty($token) || !preg_match('/^[a-zA-Z0-9_\/]+$/', $token)) {
    die("Chyba: Neplatný nebo chybějící token.");
}

// 3. Build path
$baseDir = $_SESSION['active_dir'];
$adresar = dirname($token);
$soubor = basename($token);

$filePath = $baseDir . $adresar . '/' . $soubor . '.md';

// 4. Check file existence
if (!file_exists($filePath)) {
    die("Error: File not found."); 
}

// 5. Load file content
$mdContent = file_get_contents($filePath);

// 6. Convert Markdown to HTML
if (file_exists('Parsedown.php')) {
    require_once 'Parsedown.php';
    $Parsedown = new Parsedown();
    $htmlContent = $Parsedown->text($mdContent);
} else {
    $htmlContent = htmlspecialchars($mdContent);
}

// --- ADJUST IMAGE AND VIDEO PATHS ---
$lastPos = strrpos($token, '%2F');
if ($lastPos !== false) {
    $tokenDir = substr($token, 0, $lastPos + 3);
} else {
    $lastPosSlash = strrpos($token, '/');
    if ($lastPosSlash !== false) {
        $tokenDir = substr($token, 0, $lastPosSlash + 1);
    } else {
        $tokenDir = '';
    }
}

// Definition of supported video extensions and MIME types
$videoMimeTypes = [
    'mp4'  => 'video/mp4',
    'webm' => 'video/webm',
    'ogg'  => 'video/ogg',
    'ogv'  => 'video/ogg',
    'mov'  => 'video/quicktime',
    'avi'  => 'video/x-msvideo'
];

// 1. Process <img> tags generated from Markdown (convert video extensions to <video>)
$htmlContent = preg_replace_callback('/<img\s+([^>]*?)src=["\']([^"\']+)["\']([^>]*)>/i', function($matches) use ($tokenDir, $videoMimeTypes) {
    $attrBefore = $matches[1];
    $src = $matches[2];
    $attrAfter = $matches[3];

    $ext = strtolower(pathinfo(parse_url($src, PHP_URL_PATH), PATHINFO_EXTENSION));

    if (!preg_match('#^(https?:|//)#i', $src)) {
        $mediaToken = $tokenDir . ltrim($src, '/');
        $src = 'image.php?token=' . urlencode($mediaToken);
    }

    // If it is a video, replace <img> with <video>
    if (isset($videoMimeTypes[$ext])) {
        return '<video controls ' . $attrBefore . $attrAfter . '><source src="' . htmlspecialchars($src) . '" type="' . $videoMimeTypes[$ext] . '">Váš prohlížeč nepodporuje přehrávání videa.</video>';
    }

    return '<img ' . $attrBefore . 'src="' . htmlspecialchars($src) . '"' . $attrAfter . '>';
}, $htmlContent);

// 2. Process manually written HTML <video> and <source> tags
$htmlContent = preg_replace_callback('/<(video|source)\s+([^>]*?)src=["\']([^"\']+)["\']/i', function($matches) use ($tokenDir) {
    $tag = $matches[1];
    $attr = $matches[2];
    $src = $matches[3];

    if (!preg_match('#^(https?:|//)#i', $src)) {
        $mediaToken = $tokenDir . ltrim($src, '/');
        $src = 'image.php?token=' . urlencode($mediaToken);
    }

    return '<' . $tag . ' ' . $attr . 'src="' . htmlspecialchars($src) . '"';
}, $htmlContent);
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rozvržení oken</title>
 	<link rel="stylesheet" href="css/md_token.css">
</head>
<body>

    <header class="header">&gt;&nbsp;<?php echo htmlspecialchars($token); ?></header>

    <div class="content-container">
        <div class="panel left-panel" id="leftPanel">
        </div>

        <div class="resizer" id="resizer">
            <button class="toggle-btn" id="toggleBtn" title="Minimovat / Obnovit">▶</button>
        </div>

        <div class="panel right-panel" id="rightPanel">
			<?php echo $htmlContent; ?>
        </div>
    </div>

    <script>
        const resizer = document.getElementById('resizer');
        const leftPanel = document.getElementById('leftPanel');
        const toggleBtn = document.getElementById('toggleBtn');
        const container = resizer.parentElement;
        const content = document.getElementById('rightPanel');
		   
        let isResizing = false;
        let previousWidth = 250;
        let isMinimized = true;

        document.addEventListener('DOMContentLoaded', () => {

              // 1. Generate Table of Contents (TOC) from headings in the right panel
            const headings = content.querySelectorAll('h1, h2, h3, h4, h5, h6');
            headings.forEach((heading, index) => {
                if (!heading.id) {
                    heading.id = 'heading-' + index;
                }

                const link = document.createElement('a');
                link.href = '#' + heading.id;
                link.textContent = heading.textContent;
                link.classList.add('toc-' + heading.tagName.toLowerCase());
                link.title = heading.textContent;

                leftPanel.appendChild(link);
				leftPanel.appendChild(document.createElement('br'));
            });
			
          // Mouse dragging
        resizer.addEventListener('mousedown', (e) => {
            if (e.target === toggleBtn) return; // Ignore click on toggle button
            isResizing = true;
            document.body.style.cursor = 'col-resize';
            document.body.style.userSelect = 'none';
        });

        document.addEventListener('mousemove', (e) => {
            if (!isResizing) return;

            const containerRect = container.getBoundingClientRect();
            const pointerRelativeX = e.clientX - containerRect.left;
            
            const minWidth = 5;
            const maxWidth = containerRect.width - 100;

            let newWidth = pointerRelativeX;
            if (newWidth < minWidth) newWidth = minWidth;
            if (newWidth > maxWidth) newWidth = maxWidth;

            leftPanel.style.width = `${newWidth}px`;
            
            // Update button state if dragged manually to min width
            if (newWidth <= 5) {
                isMinimized = true;
                toggleBtn.textContent = '▶';
            } else {
                isMinimized = false;
                toggleBtn.textContent = '◀';
                previousWidth = newWidth;
            }
        });

        document.addEventListener('mouseup', () => {
            if (isResizing) {
                isResizing = false;
                document.body.style.cursor = 'default';
                document.body.style.removeProperty('user-select');
            }
        });

         // Click on toggle button
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (isMinimized) {
                 // Restore original size
                leftPanel.style.width = `${previousWidth}px`;
                toggleBtn.textContent = '◀';
                isMinimized = false;
            } else {
                // Save current size and minimize to 5px
                const currentWidth = leftPanel.getBoundingClientRect().width;
                if (currentWidth > 5) {
                    previousWidth = currentWidth;
					if(previousWidth < 250) {
						previousWidth = 250;
					};
                }
                leftPanel.style.width = '5px';
                toggleBtn.textContent = '▶';
                isMinimized = true;
            }
        });
		});
    </script>

</body>
</html>