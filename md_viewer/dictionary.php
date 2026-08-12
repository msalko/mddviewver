<?php
require_once 'config.php';

// Write default directory to session
$_SESSION['active_dir'] = $default_directory;

// Process submitted form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['custom_dir'])) {
    $dirInput = trim($_POST['custom_dir']);
    // Basic filtering (allow only safe characters for path)
    if (preg_match('/^[a-zA-Z0-9_\-\/:]*$/', $dirInput)) {
        $_SESSION['active_dir'] = $dirInput;
    }
}

// If active directory has not been set yet, use default
if (!isset($_SESSION['active_dir'])) {
    $_SESSION['active_dir'] = $default_directory;
}

$activeDirectory = $_SESSION['active_dir'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Directory Settings</title>
	<link rel="stylesheet" href="css/adresar.css">
</head>
<body>
    <header id="topTitle" class="top-header">&gt;&nbsp;DIRECTORY_SETTINGS</header>
    
    <div class="content-wrapper">
        <div class="cyber-box">
            <p><strong>Currently set directory:</strong> <code><?= htmlspecialchars($activeDirectory) ?></code>
			<br><span>New directory must end with a / character</span>
			</p>
        </div>

        <div class="cyber-box">
            <form method="post">
                <label for="custom_dir">&gt; Enter new directory:</label>
                <input type="text" id="custom_dir" name="custom_dir" value="<?= htmlspecialchars($activeDirectory) ?>">
				<div class="btn-group">
					<button type="submit" title="Save settings"><image src="images/check.png"></button>
					<button  type="button" class="toolbar-btn" onclick="window.location.href='index.php'" title="Go to index"><image src="images/exit.png"></button>
				</div>
            </form>
        </div>
    </div>
</body>
</html>