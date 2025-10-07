<?php
function displayIndexFile($directory) {
    $filePath = $directory . DIRECTORY_SEPARATOR . 'index.php';

    if (!file_exists($filePath)) {
        echo "Le fichier index.php n'existe pas dans le répertoire : $directory\n";
        return;
    }

    if (!is_file($filePath)) {
        echo "Ce n'est pas un fichier valide : $filePath\n";
        return;
    }

    echo "\n===== index.php =====\n";
    $content = @file_get_contents($filePath);

    if ($content === false) {
        echo "Impossible de lire le fichier : $filePath\n";
    } else {
        echo $content . "\n";
    }
}

// Exemple d'utilisation
$directoryPath = ".";
displayIndexFile($directoryPath);
?>
