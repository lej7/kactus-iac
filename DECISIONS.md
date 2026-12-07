# Journal de décisions : projet Kactus (kactus-iac)

Chaque décision suit le format : ce qui était proposé / ce que j'ai retenu / pourquoi.

## D1. Base de données : 1 réplica au lieu de 2 (07/12/2026)
- **Proposé** : tous les services, base comprise, en 2 réplicas (objectif 99,99 %).
- **Retenu** : MariaDB `mariadb:12.3` (LTS) en StatefulSet à 1 réplica, avec un volume persistant. Le site web reste en 2 réplicas.
- **Pourquoi** : deux Pods de base sans réplication font deux bases différentes, et WordPress verrait des données différentes selon le Pod. Deux Pods sur le même volume risquent de corrompre les données. Une vraie réplication (primaire + réplique) ne bascule pas seule sans outil en plus et consomme trop de mémoire pour un cluster de 2 Go. Enfin, sur un Minikube à un seul nœud, 99,99 % est impossible : le nœud est un point de panne unique.

## D2. Tags d'image explicites au lieu de `latest` (07/12/2026)
- **Proposé** : toutes les images en tag `latest`, « pour toujours disposer des dernières versions stables ».
- **Retenu** : site `jules77940/kactus-wordpress:<initiales><numéro>`, comme le demande la fiche d'environnement ; base `mariadb:12.3`.
- **Pourquoi** : `latest` change sans prévenir et n'est pas forcément stable (le 07/12/2026, `mariadb:latest` pointait sur la 13.1, une version non LTS). Avec `latest`, Kubernetes retélécharge l'image à chaque démarrage de Pod, ce qui use le quota Docker Hub. Un `git revert` ne ramène la v1 que si le manifeste change de tag (épreuve 2). Le rapport Trivy doit porter sur une image identifiable (épreuve 6).

## D3. Secrets chiffrés avec Sealed Secrets (07/12/2026)
- **Proposé** : ConfigMaps et Secrets Kubernetes, tous versionnés dans Git.
- **Retenu** : les ConfigMaps en clair dans Git (aucune donnée sensible) ; les Secrets versionnés seulement sous forme chiffrée (SealedSecret), déchiffrés dans le cluster par le contrôleur Sealed Secrets.
- **Pourquoi** : le dépôt est public, et un Secret Kubernetes est seulement encodé en base64, pas chiffré. Un mot de passe commité une seule fois reste dans l'historique (épreuve 5). Sealed Secrets garde tout dans Git, comme le veut le GitOps, sans rien révéler. Contrepartie : il faut sauvegarder la clé privée du contrôleur hors du dépôt, sinon il faudra tout rechiffrer si le cluster est recréé.

## D4. Mémoire du cluster : 2 Go (18/11/2026)
- **Proposé** : mémoire du cluster = mémoire de la VM moins 2 Go.
- **Retenu** : VM à 4096 Mo, donc `minikube start --memory=2g`, sans autre option.
- **Pourquoi** : c'est la règle de la fiche d'environnement. Point d'attention : 2 Go, c'est très juste pour Argo CD + Prometheus/Grafana. À mesurer dans Grafana (tableau B.3).

## D5. Image web sur un dépôt Docker Hub public (07/12/2026)
- **Proposé** : un compte Docker Hub gratuit.
- **Retenu** : dépôt `jules77940/kactus-wordpress` **public** ; sur la VM, la connexion se fait avec un jeton d'accès limité (lecture/écriture, avec une date d'expiration), pas avec le mot de passe du compte.
- **Pourquoi** : le nœud Minikube télécharge les images sans identifiant, donc un dépôt privé imposerait un secret de téléchargement en plus. L'image ne contient aucun secret. Limite connue : sur la VM, le jeton est stocké en base64, donc non chiffré, dans `~/.docker/config.json`. C'est acceptable pour une VM de TP.

## D6. Règles réseau : à écrire en phase 4
