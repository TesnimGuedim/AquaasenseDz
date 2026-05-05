# 🌊 AquaSense DZ — Guide d'installation complet

## Prérequis

- PHP 8.0+ avec extensions : `pdo`, `pdo_mysql`, `mbstring`, `fileinfo`
- MySQL 8.0+ ou MariaDB 10.6+
- Apache 2.4+ avec `mod_rewrite` activé (ou Nginx)
- XAMPP / WAMP / Laragon (développement local)

---

## 🚀 Installation en 5 étapes

### Étape 1 — Copier les fichiers

Copiez tout le dossier `aquasense/` dans votre répertoire web :

```
XAMPP   → C:/xampp/htdocs/aquasense/
WAMP    → C:/wamp64/www/aquasense/
Linux   → /var/www/html/aquasense/
```

### Étape 2 — Créer la base de données

1. Ouvrez **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Cliquez sur **"Nouvelle base de données"**
3. Nom : `aquasense_dz` — Interclassement : `utf8mb4_unicode_ci`
4. Cliquez **Créer**
5. Sélectionnez la base `aquasense_dz`
6. Onglet **SQL** → Collez le contenu du fichier `database.sql` → Exécutez

### Étape 3 — Configurer la connexion

Ouvrez `includes/config.php` et modifiez :

```php
define('DB_HOST', 'localhost');      // Votre hôte MySQL
define('DB_NAME', 'aquasense_dz');   // Nom de la base
define('DB_USER', 'root');           // Votre utilisateur MySQL
define('DB_PASS', '');               // Votre mot de passe MySQL
```

### Étape 4 — Créer le dossier uploads

```bash
mkdir -p uploads/reports
chmod 755 uploads/
chmod 755 uploads/reports/
```

Sur Windows avec XAMPP, créez manuellement le dossier :
`C:/xampp/htdocs/aquasense/uploads/reports/`

### Étape 5 — Accéder à l'application

Ouvrez votre navigateur : `http://localhost/aquasense/`

---

## 🔑 Comptes par défaut

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | `Aquaasensedz@gmail.com` | `password` |
| Directeur | `directeur@commune.dz` | `password` |
| Agent | `i.mechoucha@commune.dz` | `password` |
| Analyste | `s.hamdi@commune.dz` | `password` |
| Citoyen | Téléphone: `0555000000` | OTP affiché en mode demo |

> ⚠️ **Changez tous les mots de passe en production !**

Pour changer un mot de passe admin dans MySQL :
```sql
UPDATE users SET password_hash = '$2y$12$VOTRE_HASH' WHERE email = 'Aquaasensedz@gmail.com';
```

Générer un hash PHP :
```php
<?php echo password_hash('VotreNouveauMotDePasse', PASSWORD_BCRYPT, ['cost'=>12]); ?>
```

---

## 🌍 Langues supportées

L'application supporte **3 langues** :
- 🇩🇿 **Arabe** (العربية) — avec direction RTL
- 🇫🇷 **Français** — direction LTR
- 🇬🇧 **Anglais** — direction LTR

La langue est sélectionnable via les boutons `ع | FR | EN` dans le header.
Elle est sauvegardée en session PHP et cookie (30 jours).

---

## 📁 Structure des fichiers

```
aquasense/
├── index.php               ← Application principale (frontend + logique)
├── database.sql            ← Schéma + données de démarrage
├── .htaccess               ← Configuration Apache
├── README.md               ← Ce fichier
├── includes/
│   ├── config.php          ← Configuration DB + helpers PHP
│   └── translations.php    ← Traductions AR/FR/EN (PHP)
├── api/
│   └── index.php           ← API AJAX (toutes les actions)
└── uploads/
    └── reports/            ← Photos uploadées par les citoyens
```

---

## 🔒 Rôles utilisateurs

| Rôle | Accès |
|------|-------|
| **Citoyen** | Envoyer blaghats, suivre, recevoir notifications, suggestions |
| **Agent** | Voir tous les blaghats, mettre à jour statuts, envoyer notifications |
| **Directeur** | Tableau de bord avancé, analyses, graphiques, durabilité |
| **Admin** | Gestion du personnel (ajout/suppression/activation) |
| **Analyste** | Données qualité eau, analyses intelligentes, prévisions |

---

## 📧 Informations de contact réelles

- **Email :** Aquaasensedz@gmail.com
- **Téléphone :** 0664584611

Ces informations apparaissent dans :
- La section Contact de la page d'accueil
- Les emails envoyés via le formulaire de contact
- Le footer

---

## 🚨 Mode Production

1. **Supprimez la ligne OTP demo** dans `api/index.php` :
   ```php
   // SUPPRIMER cette ligne en production :
   'otp_demo' => $otp,
   ```

2. **Intégrez un vrai SMS** (Twilio, Vonage, etc.) :
   ```php
   // Remplacez le commentaire par votre API SMS
   $client->messages->create($phone, ['from'=>'AquaSense','body'=>"Code: $otp"]);
   ```

3. **Activez HTTPS** et mettez à jour `.htaccess`

4. **Changez tous les mots de passe** des comptes par défaut

5. **Configurez les emails** : vérifiez que `mail()` fonctionne ou utilisez SMTP (PHPMailer)

---

## 🐛 Dépannage fréquent

**Erreur connexion DB :**
- Vérifiez que MySQL est démarré dans XAMPP
- Vérifiez les identifiants dans `config.php`

**Page blanche :**
- Activez `display_errors` dans PHP temporairement
- Consultez `error_log` d'Apache

**Uploads ne fonctionnent pas :**
- Vérifiez les permissions du dossier `uploads/`
- Vérifiez `upload_max_filesize` dans `php.ini`

**mod_rewrite non trouvé :**
- Activez `mod_rewrite` dans Apache : `a2enmod rewrite`
- Dans XAMPP : décommentez `LoadModule rewrite_module` dans `httpd.conf`

---

© 2026 AquaSense DZ — Aquaasensedz@gmail.com — 0664584611
