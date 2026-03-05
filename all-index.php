<?php
/**
 * Recursively lists files and directories starting from a given path.
 * 
 * @param string $dir The directory to scan.
 * @param string $basePath The relative path for links.
 */
function listDirectoryFiles($dir, $basePath = '.') {
    $contents = @scandir($dir);
    
    if ($contents === false) {
        return;
    }

    echo "<ul>";
    foreach ($contents as $item) {
        // Filter out dot and double-dot directory links
        if ($item !== '.' && $item !== '..') {
            $fullPath = $dir . DIRECTORY_SEPARATOR . $item;
            $relativePath = $basePath . '/' . $item;
            $isDir = is_dir($fullPath);

            echo "<li>";
            if ($isDir) {
                echo "<span class='folder'>📁 $item</span>";
                listDirectoryFiles($fullPath, $relativePath);
            } else {
                echo "<span class='file'>📄 <a href='$relativePath'>$item</a></span>";
            }
            echo "</li>";
        }
    }
    echo "</ul>";
}

$directory = __DIR__;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index of <?php echo basename($directory); ?></title>
    <link rel="stylesheet" href="assets/css/main.css?v=<?php echo filemtime('assets/css/main.css'); ?>">
</head>
<body>
    <div class="container">
        <h2>Index of <?php echo basename($directory); ?></h2>
        <?php listDirectoryFiles($directory); ?>
    </div>
</body>
</html>

