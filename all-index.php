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
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
            --accent: #38bdf8;
            --hover-bg: #334155;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 2rem;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 800px;
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        h2 {
            margin-top: 0;
            font-weight: 700;
            letter-spacing: -0.025em;
            color: var(--accent);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }

        ul {
            list-style: none;
            padding-left: 1.5rem;
            border-left: 1px solid rgba(255, 255, 255, 0.1);
        }

        li {
            margin: 0.5rem 0;
            position: relative;
        }

        .folder {
            font-weight: 600;
            color: var(--text-main);
            display: inline-block;
            margin-bottom: 0.25rem;
        }

        .file a {
            color: var(--text-dim);
            text-decoration: none;
            transition: color 0.2s, padding-left 0.2s;
            display: inline-block;
        }

        .file a:hover {
            color: var(--accent);
            padding-left: 4px;
        }

        @media (max-width: 640px) {
            body { padding: 1rem; }
            .container { padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Index of <?php echo basename($directory); ?></h2>
        <?php listDirectoryFiles($directory); ?>
    </div>
</body>
</html>

