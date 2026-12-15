# Alto Design Solution — site WordPress

Site vitrine du cabinet d'architecture **Alto Design Solution** (projet Atelier 11, équipe Digital Builders).
Le benchmark technique qui justifie les choix ci-dessous est dans [benchmark_md/](benchmark_md/README.md).

Ce dépôt contient **uniquement le code sur mesure** : le thème `alto` et le plugin `alto-core`.
WordPress, la base de données et les fichiers générés par LocalWP ne sont pas versionnés.

## Stack technique

| Élément | Version / choix | Rôle |
|---|---|---|
| WordPress | 7.2 (minimum requis : 7.1) | CMS |
| PHP | 8.3 | Serveur |
| MySQL | 8.4 | Base de données |
| Serveur web local | nginx (LocalWP) | — |
| Thème `alto` | thème bloc (FSE), `theme.json` v3 | Présentation |
| Plugin `alto-core` | sur mesure | Types de contenu, champs, fonctionnalités métier |
| Secure Custom Fields | extension | Champs personnalisés (groupes versionnés en JSON) |
| Polylang | extension | Multilingue FR / EN |
| SEOPress | extension | SEO (title, meta, Open Graph, sitemap) |
| GSAP, Photo Sphere Viewer | bibliothèques JS (à intégrer au thème) | Animations, visites 360° |
| Brevo SMTP, webhooks n8n | services externes (à configurer) | E-mails, automatisation |

Le benchmark limite le site à **6 extensions**. 4 sont installées (alto-core, SCF, Polylang, SEOPress).

## Prérequis

- Windows 10/11 (procédure testée sous Windows 11)
- [LocalWP](https://localwp.com/) 10.2 ou plus récent
- Git et VS Code
- Node.js 20+ — *uniquement* pour l'outil secondaire WordPress Playground

## Installation rapide

Procédure détaillée : [docs/installation.md](docs/installation.md).

1. Cloner le dépôt et se placer sur `develop` :
   ```bash
   git clone https://github.com/anais-sgln/Digital_builders.git
   cd Digital_builders
   git switch develop
   ```
2. Dans LocalWP, créer le site (environnement **Custom**) : nom `alto-design`, domaine `alto-design.local`, PHP 8.3, nginx, MySQL 8.4. Cliquer sur **Trust** (ligne SSL) pour activer HTTPS.
3. Relier le dépôt au site par deux **jonctions Windows** (PowerShell, sans droits administrateur) :
   ```powershell
   $wc   = "$env:USERPROFILE\Local Sites\altodesign\app\public\wp-content"
   $repo = "$env:USERPROFILE\Desktop\Digital_builders\wordpress"
   New-Item -ItemType Junction -Path "$wc\themes\alto"       -Target "$repo\themes\alto"
   New-Item -ItemType Junction -Path "$wc\plugins\alto-core" -Target "$repo\plugins\alto-core"
   ```
   Adapter les deux chemins si le site ou le dépôt sont ailleurs.
4. Dans l'administration (`https://alto-design.local/wp-admin`) :
   - Extensions : installer et activer Secure Custom Fields, Polylang, SEOPress, puis activer **Alto Core** ;
   - Apparence > Thèmes : activer **Alto** ;
   - Réglages > Général : langue Français, fuseau Paris ;
   - Réglages > Permaliens : « Titre de la publication » (`/%postname%/`).

> ⚠️ **Avant de supprimer le site dans LocalWP, supprimez les deux jonctions** (`themes\alto` et `plugins\alto-core` dans `wp-content`). Sinon la suppression peut effacer le thème et le plugin **dans le dépôt**.

## Structure du projet

```text
Digital_builders/
├── README.md
├── .gitignore / .gitattributes / .editorconfig
├── package.json, package-lock.json, blueprint.json   outil secondaire WordPress Playground
├── docs/                                             documentation technique et guide client
├── benchmark_md/                                     benchmark technique
└── wordpress/
    ├── themes/alto/          thème bloc : theme.json, templates/, parts/, assets/
    └── plugins/alto-core/    type « Projet », champs SCF versionnés (acf-json/)
```

Détails : [docs/architecture.md](docs/architecture.md).

## Workflow de développement

1. Travailler **dans le dépôt** (VS Code), jamais dans le dossier de LocalWP.
2. Démarrer le site dans LocalWP (**Start site**).
3. Recharger la page : les changements PHP, CSS, JS et templates sont pris en compte immédiatement grâce aux jonctions.
4. Les groupes de champs créés dans SCF sont enregistrés automatiquement dans `wordpress/plugins/alto-core/acf-json/` : les committer.

Branches et conventions : [docs/workflow-git.md](docs/workflow-git.md).

### Outil secondaire : WordPress Playground

Pour un test jetable (base SQLite recréée à chaque lancement, rien n'est conservé) :

```bash
npm install
npm run dev     # http://127.0.0.1:9400, session admin connectée
```

`blueprint.json` installe SCF, Polylang et SEOPress puis active le thème et le plugin. Cet outil ne remplace pas LocalWP.

## Sauvegardes

- **Code** : Git (commit + push sur GitHub).
- **Base de données** : LocalWP > clic droit sur le site > **Open site shell**, puis `wp db export ../alto-AAAA-MM-JJ.sql`. Les fichiers `*.sql` sont ignorés par Git : les conserver hors du dépôt.
- **Site complet** : LocalWP > clic droit > **Export** (archive `.zip` du site).

## Documentation

| Fichier | Contenu |
|---|---|
| [docs/installation.md](docs/installation.md) | Installation pas à pas et résolution des problèmes |
| [docs/architecture.md](docs/architecture.md) | Organisation du thème, du plugin et des contenus |
| [docs/workflow-git.md](docs/workflow-git.md) | Branches, commits, fusion |
| [docs/api.md](docs/api.md) | Endpoints REST et webhooks |
| [docs/security.md](docs/security.md) | Règles de sécurité et état de mise en œuvre |
| [docs/guide-client.md](docs/guide-client.md) | Guide d'utilisation pour le client |
