<?php
//si le repertoire n'existe pas on le cree
if (!function_exists('remove_directory')) {
    // supprime un répertoire et tout son contenu de manière récursive
    function remove_directory(string $dir): bool {
        if (!is_dir($dir)) {
            return false;
        }

        // On scanne le dossier en ignorant . et ..
        $items = array_diff(scandir($dir), ['.', '..']);

        foreach ($items as $item) {
            $path = $dir . DIRECTORY_SEPARATOR . $item;

            // Si c'est un dossier, on rappelle la fonction ou sinon on supprime le fichier
            is_dir($path) ? remove_directory($path) : unlink($path);
        }
        // Une fois vide, on supprime le dossier parent
        return rmdir($dir);
    }
}   



