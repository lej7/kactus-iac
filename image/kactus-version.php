<?php
/**
 * Plugin Name: Kactus - version de l'image
 * Description: Affiche le numéro de version de l'image en bas de chaque page.
 */

add_action('wp_footer', function () {
    $fichier = ABSPATH . 'version.txt';
    $version = is_readable($fichier) ? trim(file_get_contents($fichier)) : 'inconnue';
    echo '<p style="text-align:center">Kactus - version ' . esc_html($version) . '</p>';
});
