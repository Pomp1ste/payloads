<?php
function displayFilesContent($directory) {
    if (!is_dir($directory)) {
        echo "Invalid directory: $directory\n";
        return;
    }

    $files = scandir($directory);

    foreach ($files as $file) {
        $filePath = $directory . DIRECTORY_SEPARATOR . $file;

        // Skip . and .., only process files
        if ($file === '.' || $file === '..') {
            continue;
        }

        if (is_file($filePath)) {
            echo "\n===== $file =====\n";
            $content = @file_get_contents($filePath);

            if ($content === false) {
                echo "Could not read file: $filePath\n";
            } else {
                echo $content . "\n";
            }
        }
    }
}

// Example usage
$directoryPath = ".";
displayFilesContent($directoryPath);
?>
