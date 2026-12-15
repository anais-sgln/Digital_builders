# Workflow Git

Dépôt : `https://github.com/anais-sgln/Digital_builders`

## Branches

| Branche | Rôle | Règle |
|---|---|---|
| `main` | Version stable | Jamais de commit direct ; reçoit uniquement des fusions de `develop` validées |
| `develop` | Intégration | Base de toutes les branches de fonctionnalité |
| `feature/theme-alto` | Thème | Créée depuis `develop` |
| `feature/alto-core` | Plugin (types, champs, rôles) | Créée depuis `develop` |
| `feature/seo` | SEO / SEOPress | Créée depuis `develop` |
| `feature/fonctionnalite-metier` | Fonctionnalité sur mesure | Créée depuis `develop` |

Seules `main` et `develop` existent pour l'instant ; les branches `feature/*` sont créées au démarrage de chaque chantier.

## Cycle de travail

```bash
# 1. Partir d'un develop à jour
git switch develop
git pull

# 2. Créer la branche de fonctionnalité
git switch -c feature/theme-alto

# 3. Travailler, puis committer par petites étapes
git status
git add wordpress/themes/alto
git commit -m "Thème : ajout du template single-projet"

# 4. Publier la branche
git push -u origin feature/theme-alto

# 5. Ouvrir une Pull Request feature/theme-alto → develop sur GitHub, relire, fusionner.

# 6. Livraison : Pull Request develop → main quand develop est stable et testé.
```

## Messages de commit

Format court, en français, à l'impératif ou au nom : `Plugin : type Événement`, `Thème : correction du contraste du pied de page`.
Un commit = un changement cohérent.

## Ce qui n'est jamais versionné

Le `.gitignore` exclut notamment : WordPress Core, `wp-config.php`, les fichiers de LocalWP, `uploads/`, les bases et exports (`*.sql`, `*.zip`, `*.wpress`), `.env*`, les clés (`*.pem`, `*.key`), les journaux, les caches, `node_modules/`, `vendor/`, les fichiers système Windows.

Vérifier avant chaque commit :

```bash
git status          # aucun fichier inattendu
git diff --staged   # relire ce qui part
```

Le `.gitattributes` impose des fins de ligne LF (cohérent avec `.editorconfig`).
