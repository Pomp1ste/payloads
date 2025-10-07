<?php
// Get all files in current directory
$files = scandir(__DIR__);

// Filter out . and ..
foreach ($files as $file) {
    if (is_file($file)) {
        echo "<h3>File: " . htmlspecialchars($file) . "</h3>";
        echo "<pre>";

        // Only show content if it's likely text
        $mime = mime_content_type($file);
        if (str_starts_with($mime, 'text') || $mime === 'application/json' || $mime === 'application/xml') {
            echo htmlspecialchars(file_get_contents($file));
        } else {
            echo "[Skipped binary or non-text file]";
        }

        echo "</pre><hr>";
    }
}
?>
