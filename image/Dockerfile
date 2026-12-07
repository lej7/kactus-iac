# Image web Kactus : WordPress officiel + affichage de la version
FROM wordpress:7.1.5-php8.3-apache

# Numéro de version, lu dans le fichier VERSION du dépôt
COPY VERSION /usr/src/wordpress/version.txt
# Extension « must-use » qui affiche la version en bas de chaque page
COPY kactus-version.php /usr/src/wordpress/wp-content/mu-plugins/kactus-version.php
