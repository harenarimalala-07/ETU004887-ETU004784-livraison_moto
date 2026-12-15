# Projet Livraison moto — PHP Flight + MySQL

> Cette version utilise **MySQL 8.0+**, pas SQLite ni Oracle.

## Installation

1. Créer les tables : `mysql -u root -p < create_tables.sql`
2. Insérer les données : `mysql -u root -p livraison_moto < insert_data.sql`
3. Vérifier `app/config/config.php` (hôte, utilisateur et mot de passe MySQL).
4. Lancer : `php -S localhost:8000 -t public` puis ouvrir `http://localhost:8000`.

Le script `create_tables.sql` recrée les tables de la base `livraison_moto` : les données existantes de ces tables sont supprimées. Le script `insert_data.sql` charge les données de démonstration.

Voir aussi `docs/INSTALLATION_MYSQL.md`.

---

# ETU004887-ETU004784-livraison_moto
