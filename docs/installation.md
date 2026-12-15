# Installation de l'environnement local

Configuration de référence, testée le 15/12/2026 :

| Élément | Valeur |
|---|---|
| LocalWP | 10.2 |
| Nom du site dans LocalWP | `Alto_design` (dossier `~/Local Sites/altodesign`) |
| Domaine | `https://alto-design.local` |
| PHP | 8.3.37 |
| Serveur web | nginx 1.26.1 |
| Base de données | MySQL 8.4.0, base `local` |
| E-mails | Mailpit 1.24.1 (intégré à LocalWP) |
| WordPress | 7.2, français, fuseau Europe/Paris, permaliens `/%postname%/` |

## 1. Récupérer le dépôt

```bash
git clone https://github.com/anais-sgln/Digital_builders.git
cd Digital_builders
git switch develop
```

Si la branche `develop` existe déjà sur GitHub mais pas en local, `git switch develop` la crée et la relie automatiquement à `origin/develop`.

## 2. Créer le site dans LocalWP

1. **+** (en bas à gauche) > **Create a new site** > **Continue**.
2. **Site name** : `alto-design`. Dans **Advanced options**, vérifier le domaine `alto-design.local`.
3. Environnement **Custom** :
   - PHP **8.3.x** (Local le télécharge s'il n'est pas présent) ;
   - Web server **nginx** ;
   - Database **MySQL 8.4.0**.
4. Identifiant administrateur : **pas `admin`**, mot de passe fort, conservé dans un gestionnaire de mots de passe (jamais dans le dépôt).
5. Onglet **Overview** > ligne **SSL** > **Trust**.

> Le thème et le plugin exigent **PHP 8.3** et **WordPress 7.1** au minimum. Si LocalWP installe une version plus ancienne de WordPress, faire la mise à jour (Tableau de bord > Mises à jour) avant d'activer le thème.

### Domaine et HTTPS

Si le domaine doit être modifié : **Overview** > **Site domain** > **Change** (LocalWP met à jour la base).

Après activation du certificat, les adresses de WordPress doivent être passées en `https` (Open site shell) :

```bash
wp search-replace 'http://alto-design.local' 'https://alto-design.local' --all-tables
```

## 3. Relier le dépôt au site (jonctions Windows)

Le thème et le plugin restent dans le dépôt. Deux **jonctions** les font apparaître dans `wp-content` : une seule copie des fichiers, pas de synchronisation à lancer, pas de droits administrateur nécessaires.

PowerShell :

```powershell
$wc   = "$env:USERPROFILE\Local Sites\altodesign\app\public\wp-content"
$repo = "$env:USERPROFILE\Desktop\Digital_builders\wordpress"
New-Item -ItemType Junction -Path "$wc\themes\alto"       -Target "$repo\themes\alto"
New-Item -ItemType Junction -Path "$wc\plugins\alto-core" -Target "$repo\plugins\alto-core"
```

Vérifier :

```powershell
Get-Item "$wc\themes\alto","$wc\plugins\alto-core" | Select-Object FullName, LinkType, Target
```

`LinkType` doit valoir `Junction`.

> ⚠️ **Avant de supprimer le site dans LocalWP**, supprimer les jonctions (cela ne supprime que le lien, pas le dépôt) :
> ```powershell
> (Get-Item "$wc\themes\alto").Delete()
> (Get-Item "$wc\plugins\alto-core").Delete()
> ```

Pourquoi des jonctions plutôt qu'une copie : une copie crée deux versions du thème, demande un script de synchronisation et expose au risque de modifier la mauvaise copie. Les liens symboliques (`mklink /D`) demandent le mode développeur ou les droits administrateur ; les jonctions non.

## 4. Configurer WordPress

Dans `https://alto-design.local/wp-admin` :

1. **Extensions > Ajouter** : installer et activer *Secure Custom Fields*, *Polylang*, *SEOPress*.
2. **Extensions** : activer **Alto Core** (il fonctionne aussi sans le thème Alto).
3. **Apparence > Thèmes** : activer **Alto**.
4. **Réglages > Général** : titre « Alto Design Solution », langue Français, fuseau horaire Paris.
5. **Réglages > Permaliens** : « Titre de la publication ».
6. **Langues** (Polylang) : ajouter Français (langue par défaut) puis English.

Équivalent en ligne de commande (LocalWP > clic droit sur le site > **Open site shell**) :

```bash
wp plugin install secure-custom-fields polylang wp-seopress --activate
wp plugin activate alto-core
wp theme activate alto
wp language core install fr_FR --activate
wp option update timezone_string Europe/Paris
wp option update blogname "Alto Design Solution"
wp rewrite structure '/%postname%/'
```

### Mode débogage

Dans `app/public/wp-config.php` du site (fichier non versionné) :

```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );      // erreurs dans wp-content/debug.log
define( 'WP_DEBUG_DISPLAY', false ); // pas d'affichage à l'écran
define( 'WP_ENVIRONMENT_TYPE', 'local' );
```

### E-mails

En local, tous les e-mails envoyés par WordPress sont interceptés par **Mailpit** : LocalWP > onglet **Tools** > **Mailpit** > **Open Mailpit**. Aucun e-mail ne part réellement. Brevo SMTP sera configuré pour la production.

## 5. Vérifier l'installation

| Test | Résultat attendu |
|---|---|
| `https://alto-design.local/` | Page d'accueil du thème Alto, sans avertissement de certificat |
| `https://alto-design.local/wp-admin` | Connexion administrateur |
| `https://alto-design.local/projets/` | Archive des projets (200) |
| `https://alto-design.local/wp-json/wp/v2/projet` | JSON (200) |
| Modifier `assets/css/main.css` dans le dépôt | Visible après rechargement |
| `wp-content/debug.log` | Absent ou vide |

## Résolution des problèmes courants

| Symptôme | Cause / solution |
|---|---|
| « Ce thème nécessite une version plus récente de PHP / WordPress » | Le site tourne en PHP < 8.3 ou WordPress < 7.1. Changer la version PHP dans **Overview** (LocalWP), mettre à jour WordPress. |
| Le thème ou le plugin n'apparaît pas | Jonction absente ou cassée : relancer la vérification de l'étape 3. |
| `/projets/` renvoie 404 | Règles de réécriture à régénérer : Réglages > Permaliens > **Enregistrer** (sans rien changer). |
| Avertissement de certificat | **Overview** > SSL > **Trust**, puis redémarrer le navigateur. |
| Contenu mixte / liens en `http://` | Relancer le `wp search-replace` de l'étape 2. |
| Le site ne démarre pas (port occupé) | Arrêter les autres sites LocalWP ou logiciels utilisant les ports (Skype, XAMPP, WAMP…). |
| `Unable to load dynamic library 'php_imagick.dll'` dans un terminal | Avertissement du PHP en ligne de commande hors du shell LocalWP ; sans effet sur le site. Utiliser **Open site shell**. |
| Une erreur PHP | Lire `wp-content/debug.log`, corriger la cause ; ne pas masquer l'erreur. |
