# Installation MySQL

Prérequis : MySQL 8.0+ et PHP avec les extensions `pdo` et `pdo_mysql`.

Depuis la racine du projet :

```bash
mysql -u root -p < create_tables.sql
mysql -u root -p livraison_moto < insert_data.sql
php -S localhost:8000 -t public
```

Puis ouvrir `http://localhost:8000`. Par défaut, la configuration utilise l'utilisateur MySQL `root` sans mot de passe. Si votre compte est différent, définir `DB_USER` et `DB_PASS` dans l'environnement ou modifier `app/config/config.php`.

Les scripts SQL sont prévus pour MySQL 8.0+ (fonctions de fenêtrage et CTE récursives). Les anciens fichiers SQLite et la base `app.sqlite` ne sont plus utilisés.
