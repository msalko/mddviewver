<?php
require_once 'config.php';

// === CONFIGURATION ===
// 20260524
$baseDir = $_SESSION['active_dir'] ;
 $baseAlias = $baseDir; 

/* === PHP LOGIC === */

// 1. Get and sanitize parameter
$requestDir = isset($_GET['dir']) ? $_GET['dir'] : '';
$requestDir = trim(str_replace(['../', '..\\'], '', $requestDir), '/\\');

// 2. Build path
$currentPath = $baseDir . ($requestDir ? '/' . $requestDir : '');

// 3. Security fallback
if (!is_dir($currentPath) || strpos(realpath($currentPath), realpath($baseDir)) !== 0) {
    $currentPath = $baseDir;
    $requestDir = '';
}

/** Function to load content */
function getDirectoryContent($path) {
    $items = @scandir($path);
    if (!$items) return ['folders' => [], 'files' => []];

    $folders = [];
    $files = [];

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $itemPath = $path . '/' . $item;
        if (is_dir($itemPath)) {
            $folders[] = $item;
        } else {
            $ext = strtolower(pathinfo($item, PATHINFO_EXTENSION));
            if ($ext === 'md') $files[] = $item;
        }
    }
    return ['folders' => $folders, 'files' => $files];  
}

$content = getDirectoryContent($currentPath);

$iframeSrc = ''; // Default state is empty

// 1. Priority: If index.md exists in current folder, use it
$folderIntro = $currentPath . '/index.md';
if (file_exists($folderIntro)) {
    $token = ($requestDir ? $requestDir . '/' : '') . 'index';
    $iframeSrc = 'md_token.php?token=' . urlencode($token);
} 
// 2. Fallback: If in root and index.md is missing, try uvod.md
elseif ($requestDir === '' && file_exists($baseDir . '/uvod.md')) {
    $iframeSrc = 'md_token.php?token=' . urlencode('uvod');
}

// PATH PREPARATION (BREADCRUMB NAVIGATION - VERTICAL)
// Split path "folder/subfolder" into array ['folder', 'subfolder']
$pathParts = $requestDir ? explode('/', $requestDir) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MD Knowledge</title>
	<link rel="stylesheet" href="css/base.css">
</head>
<body>

    <header class="top-header"> Engineer Notebook</header>
	<div class="toolbar">
    <button class="toolbar-btn" onclick="window.location.href='dictionary.php'">
        <image src="images/settings.png">
    </button>
</div>
    <div class="main-container">
        
        <div class="left-panel-container" id="leftPanel">
            
            <div class="path-panel" id="pathPanel">
                <?php
                // Link to ROOT
                echo '<a href="?dir=" class="path-item ' . ($requestDir == '' ? 'active' : '') . '">
                        <span class="path-arrow">ROOT</span> /
                      </a>';

                // Display individual levels
                $cumulativePath = '';
                foreach ($pathParts as $index => $part) {
                    if ($part === '') continue; // Guard against empty parts
                    
                    // Append path: folder -> folder/subfolder
                    $cumulativePath .= ($index > 0 ? '/' : '') . $part;
                    
                    // Is last item? (Current folder)
                    $isActive = ($index === count($pathParts) - 1);
                    
                    echo '<a href="?dir=' . urlencode($cumulativePath) . '" class="path-item ' . ($isActive ? 'active' : '') . '">
                            <span class="path-arrow">↳</span> ' . htmlspecialchars($part) . '
                          </a>';
                }
                ?>
                <div id="scrollTarget"></div>
            </div>

            <div class="gutter-horizontal" id="resizerHorizontal"></div>

            <div class="files-panel" id="filesPanel">
                <?php
                // Back button (if not in root)
                if ($requestDir !== '') {
                    $parentDir = dirname($requestDir);
                    if ($parentDir === '.') $parentDir = '';
                    echo '<a href="?dir=' . urlencode($parentDir) . '" class="file-link" style="color:var(--neon-green); border-bottom:1px dashed #333; margin-bottom:10px;font-weight: bold;">
                            <span class="icon">▲</span> .. (Back)
                          </a>';
                }

                // Folders
                foreach ($content['folders'] as $folder) {
                    $newPath = ($requestDir ? $requestDir . '/' : '') . $folder;
                    echo '<a href="?dir=' . urlencode($newPath) . '" class="file-link">
                            <span class="icon folder-icon">▪</span> [' . htmlspecialchars($folder) . ']
                          </a>';
                }

                // Files
                if (empty($content['files'])) {
                     if (empty($content['folders'])) echo '<div style="color:#555; padding:10px;">[EMPTY]</div>';
                } else {
                    foreach ($content['files'] as $file) {
                        $tokenWithoutExt = pathinfo($file, PATHINFO_FILENAME); 
                        $fullToken = ($requestDir ? $requestDir . '/' : '') . $tokenWithoutExt;
                        
                        echo '<a href="md_token.php?token=' . urlencode($fullToken) . '" target="previewFrame" class="file-link">
                                <span class="icon file-icon">►</span> ' . htmlspecialchars($file) . '
                              </a>';
                    }
                }
                ?>
            </div>
        </div>

        <div class="gutter-vertical" id="resizerVertical"></div>

        <div class="preview-panel">
            <iframe name="previewFrame" title="Preview" src="<?php echo $iframeSrc; ?>"></iframe>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // === 1. RESIZING LOGIC ===
            const body = document.body;

            // -- Vertical resizing (Left panel width) --
            const resizerVert = document.getElementById('resizerVertical');
            const leftPanel = document.getElementById('leftPanel');
            
            resizerVert.addEventListener('mousedown', function(e) {
                e.preventDefault();
                const startX = e.clientX;
                const startWidth = parseInt(window.getComputedStyle(leftPanel).width, 10);
                
                const onMouseMove = function(e) {
                    const newWidth = startWidth + (e.clientX - startX);
                    if (newWidth > 150 && newWidth < 800) {
                        leftPanel.style.width = newWidth + 'px';
                    }
                };
                
                const onMouseUp = function() {
                    document.removeEventListener('mousemove', onMouseMove);
                    document.removeEventListener('mouseup', onMouseUp);
                    body.classList.remove('resizing');
                    resizerVert.classList.remove('active');
                };
                
                document.addEventListener('mousemove', onMouseMove);
                document.addEventListener('mouseup', onMouseUp);
                body.classList.add('resizing');
                resizerVert.classList.add('active');
            });

            // -- Horizontal resizing (Path panel height) --
            const resizerHoriz = document.getElementById('resizerHorizontal');
            const pathPanel = document.getElementById('pathPanel');

            resizerHoriz.addEventListener('mousedown', function(e) {
                e.preventDefault();
                const startY = e.clientY;
                const startHeight = parseInt(window.getComputedStyle(pathPanel).height, 10);

                const onMouseMove = function(e) {
                    const newHeight = startHeight + (e.clientY - startY);
                    // Height limits (min 50px, max 500px)
                    if (newHeight > 50 && newHeight < 500) {
                        pathPanel.style.height = newHeight + 'px';
                    }
                };

                const onMouseUp = function() {
                    document.removeEventListener('mousemove', onMouseMove);
                    document.removeEventListener('mouseup', onMouseUp);
                    body.classList.remove('resizing');
                    resizerHoriz.classList.remove('active');
                };

                document.addEventListener('mousemove', onMouseMove);
                document.addEventListener('mouseup', onMouseUp);
                body.classList.add('resizing');
                resizerHoriz.classList.add('active');
            });

            // === 2. AUTO-SCROLL TO PATH END ===
            // Ensures active folder is visible
            const scrollTarget = document.getElementById('scrollTarget');
            if (scrollTarget) {
                scrollTarget.scrollIntoView({ block: "end", behavior: "smooth" });
            }
        });
    </script>
</body>
</html>