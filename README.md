# Protect’Bat · Socle partagé

Première livraison locale pour Kenny et Jordy. Branche de travail feat/shared-symfony-foundation, basée sur origin/feat/backend-symfony. Aucun push ni commit effectué.

## Installation

PHP 8.3 ou ultérieur et Composer sont nécessaires. Activer notamment pdo_mysql, mbstring, intl, fileinfo, openssl et les extensions standard Symfony. Pour les tests SQLite, activer pdo_sqlite.

~~~sh
composer install
php bin/console about
~~~

Configurer les identifiants locaux MySQL/MariaDB dans .env.local avec DATABASE_URL et un APP_SECRET propre au poste. .env fournit un exemple MySQL 8.0.32. Adapter serverVersion à la version réelle du serveur. Créer une base vide réservée au projet avant la migration. Ne jamais utiliser une base existante contenant d'autres données.

Pour une prévisualisation sans serveur MySQL, utiliser dans .env.local les lignes suivantes. Remplacer le secret.

~~~dotenv
DATABASE_URL="sqlite:///%kernel.project_dir%/var/preview.db"
APP_SECRET=replace-with-a-local-random-value
~~~

~~~sh
php bin/console doctrine:migrations:migrate
php bin/console app:seed-demo
php bin/console doctrine:schema:validate
symfony server:start
~~~

Sans Symfony CLI, utiliser en développement php -S 127.0.0.1:8000 -t public public/index.php pour les pages PHP. Symfony CLI est préférable pour servir aussi les fichiers statiques et les assets.

## Livré

- Symfony 7.4.27, Doctrine ORM 3.8 et AssetMapper/importmap.
- Résolution Composer ciblant PHP 8.3.32.
- Entités User, Prestation, Chantier, ChantierImage, Temoignage, DemandeDevis, PieceJointe.
- Migration initiale pour SQLite et MySQL/MariaDB. Exécutée et validée sur SQLite et sur MySQL 8.4 (tables en utf8mb4, 22 décembre 2026).
- Routes GET app_accueil /, app_prestations /prestations, app_chantiers /realisations, app_chantier_show /realisations/{slug}.
- Templates aux chemins convenus, avec mentions historiques et états vides. Affichage volontairement élémentaire pour commencer le design.
- app:seed-demo, uniquement en environnement dev, ajoute trois prestations et cinq chantiers sans effacer les données. Il ne crée ni compte ni témoignage.
- Les associations prestation/chantier du jeu de démonstration sont des exemples à valider. Aucun détail technique ni résultat chiffré n'est inventé.

## Contrat Twig

Accueil reçoit prestations, chantiers (3 publiés), temoignages (2 publiés).
Prestations reçoit prestations. Réalisations reçoit chantiers. Détail reçoit chantier.
Seuls les éléments publiés sont exposés. Slug absent ou non publié renvoie 404.
Chantier expose prestations, images, couverture nullable, imagesClassiques et pairesAvantApres.
Les deux côtés d'une paire peuvent être nullables. Aucun curseur avant/après ne doit supposer leur présence.
La propriété publique d'image est url. nomStocke est un détail de stockage.
La couverture est contrôlée par le setter et le validateur. Le formulaire admin filtré reste à construire.

## À développer ensuite

Les formulaires et leurs validations complètes, CSRF, honeypot, envoi d'e-mails, uploads publics/privés, authentification, administration et leurs tests ne sont pas livrés. Les entités seules ne constituent pas une validation des soumissions.
Les routes entreprise, diagnostic, devis et pages légales ne sont pas encore implémentées.
Aucun fichier utilisateur n'est actuellement accepté ni envoyé. MAILER_DSN est désactivé.
Le nom Le Béal reste à confirmer et n'est pas utilisé dans les données de démonstration.
Les migrations initiales ne proposent pas de suppression automatique des données au retour arrière. Préparer une sauvegarde et une procédure de restauration pour la livraison.

## Vérifications

~~~sh
php bin/phpunit
php bin/console lint:twig templates
php bin/console lint:yaml config
php bin/console lint:container
composer validate --strict
composer audit
~~~

Vérification locale du 21 décembre 2026 avec PHP 8.4.4, SQLite et dépendances résolues pour 8.3.32. PHP 8.3 et MySQL ne sont pas disponibles sur le poste de vérification. Exécuter également ces contrôles sur l'environnement cible.
Les tests utilisent une base SQLite en mémoire, indépendante des données locales.

## Collaboration

Jordy doit relire le socle et vérifier MySQL avant fusion. Les dossiers serveur et frontend ont été créés conformément à l'autorisation mise à jour de Kenny. Reprendre ensuite la répartition des responsabilités et les branches frontend/backend convenues.
Le dépôt est public. Exclure secrets, données de prospects et médias non autorisés.

