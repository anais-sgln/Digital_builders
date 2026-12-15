# Architecture

## Principe

| Responsabilité | Emplacement | Pourquoi |
|---|---|---|
| Présentation (mise en page, styles, animations) | thème `alto` | Peut être remplacé sans perdre de contenu |
| Données et logique métier (types de contenu, champs, API, webhooks, rôles) | plugin `alto-core` | Les contenus survivent à un changement de thème |
| Contenus éditoriaux | base de données, saisis dans l'administration | Autonomie du client : **aucun texte éditorial écrit en dur** dans le code |

Le plugin ne dépend pas du thème (testé : il s'active avec un thème par défaut).

## Thème `alto` (`wordpress/themes/alto/`)

Thème bloc (Full Site Editing).

| Fichier | Rôle |
|---|---|
| `style.css` | En-tête de déclaration du thème (requiert WordPress 7.1, PHP 8.3) |
| `theme.json` | Réglages et styles globaux (palette, largeurs, zones de templates) |
| `functions.php` | Chargement de `assets/css/main.css` et `assets/js/main.js` (`defer`, pied de page) |
| `templates/index.html` | Template par défaut : en-tête, liste des publications, pied de page |
| `parts/header.html` | Titre du site + navigation |
| `parts/footer.html` | Titre du site (provenant de Réglages > Général) |
| `assets/css/main.css` | Styles complémentaires ; désactive les animations si `prefers-reduced-motion` |
| `assets/js/main.js` | Point d'entrée JS (GSAP, Photo Sphere Viewer à venir) |

**État actuel : socle minimal.** À développer : charte graphique (couleurs, typographies, espacements dans `theme.json`), templates `front-page`, `page`, `single-projet`, `archive-projet`, `404`, intégration de GSAP et Photo Sphere Viewer (fichiers locaux dans `assets/`, sans CDN).

## Plugin `alto-core` (`wordpress/plugins/alto-core/`)

| Fichier | Rôle |
|---|---|
| `alto-core.php` | Déclaration, chargement des fichiers, `flush_rewrite_rules` à l'activation et à la désactivation |
| `includes/post-types.php` | Type de contenu `projet` (URL `/projets/`, REST activé, libellés FR) |
| `includes/fields-json.php` | Enregistre et charge les groupes de champs SCF dans `acf-json/` |
| `acf-json/` | Groupes de champs SCF au format JSON, versionnés |

Organisation prévue pour la suite (un fichier par responsabilité dans `includes/`) :

```text
includes/
├── post-types.php     projets (fait) ; réalisations, événements (à faire)
├── fields-json.php    champs SCF (fait)
├── roles.php          rôles et capacités (à faire)
├── rest.php           endpoints REST personnalisés (à faire)
├── webhooks.php       webhooks n8n entrants / sortants (à faire)
└── <metier>.php       fonctionnalité métier sur mesure (à définir)
```

## Contenus

| Contenu | Mise en œuvre | État |
|---|---|---|
| Pages | Pages WordPress | Disponible |
| Actualités | Articles WordPress | Disponible |
| Projets architecturaux | Type `projet` (alto-core) | Créé (titre, contenu, image, extrait) |
| Réalisations | À décider : type dédié ou catégorie de `projet` | À faire |
| Événements | Type `evenement` (alto-core) + champs date/lieu | À faire |
| Images | Médiathèque WordPress | Disponible |
| Multilingue FR/EN | Polylang | Installé, langues à configurer |
| Champs spécifiques | Secure Custom Fields, groupes dans `acf-json/` | Installé, aucun groupe créé |
| SEO | SEOPress | Installé, assistant à configurer |

## Environnement local

Le code est dans le dépôt ; LocalWP l'utilise via deux jonctions Windows (voir [installation.md](installation.md#3-relier-le-dépôt-au-site-jonctions-windows)).

```text
Local Sites/altodesign/app/public/wp-content/
├── themes/alto        ──jonction──▶ Digital_builders/wordpress/themes/alto
└── plugins/alto-core  ──jonction──▶ Digital_builders/wordpress/plugins/alto-core
```
