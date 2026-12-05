# Tounsi Market

Marketplace tunisien responsive en PHP 8 + MySQL.

## Fonctionnalités prévues
- Inscription et connexion vendeurs
- Profil magasin
- Produits, catégories, villes
- Recherche et filtres
- Contact vendeur via WhatsApp ou téléphone
- Interface arabe RTL
- Devise TND

## Configuration locale
1. Importer `database/schema.sql` dans MySQL.
2. Copier `config/database.example.php` vers `config/database.php`.
3. Renseigner les identifiants MySQL dans `config/database.php`.
4. Servir le dossier `public/` avec PHP:

```bash
php -S localhost:8080 -t public
```

## Sécurité
Ne jamais publier `config/database.php` ou les identifiants réels.
