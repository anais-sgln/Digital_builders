# API et interopérabilité

Base des URL en local : `https://alto-design.local/wp-json/`

## Endpoints disponibles

| Méthode | Route | Accès | Fournie par |
|---|---|---|---|
| GET | `/wp/v2/projet` | Public (projets publiés) | alto-core (`show_in_rest`) |
| GET | `/wp/v2/projet/<id>` | Public | alto-core |
| POST / PUT / DELETE | `/wp/v2/projet[/<id>]` | Authentifié, selon les capacités de l'utilisateur | WordPress |
| GET | `/wp/v2/pages`, `/wp/v2/posts`, `/wp/v2/media` | Public | WordPress |

Test :

```bash
curl https://alto-design.local/wp-json/wp/v2/projet
```

Les champs SCF ne sont pas encore exposés dans l'API (aucun groupe créé).

## Authentification des comptes techniques

Pour un outil externe (n8n), utiliser les **mots de passe d'application** WordPress :

1. Créer un utilisateur dédié par outil (ex. `n8n-bot`), avec le rôle le plus limité possible.
2. Profil de cet utilisateur > **Mots de passe d'application** > créer.
3. L'outil s'authentifie en HTTP Basic (`utilisateur:mot-de-passe-application`), **uniquement en HTTPS**.
4. Le mot de passe est stocké dans l'outil (n8n), jamais dans le dépôt.

Un rôle technique sur mesure, limité aux capacités nécessaires, sera défini dans `alto-core` (`includes/roles.php`).

## Webhooks n8n — prévu, non implémenté

| Sens | Principe | Protection prévue |
|---|---|---|
| Sortant (WordPress → n8n) | Sur un événement (ex. publication d'un projet, envoi d'un formulaire), `wp_remote_post` vers l'URL du webhook n8n | URL et secret en constantes dans `wp-config.php` (hors Git), signature HMAC dans un en-tête, délai d'attente court, erreurs journalisées |
| Entrant (n8n → WordPress) | Route REST `alto/v1/...` déclarée dans `alto-core` | `permission_callback` obligatoire (jamais `__return_true` pour une écriture), vérification de la signature, validation et assainissement de chaque paramètre (`args` + `sanitize_callback`) |

Ce document sera complété à chaque endpoint ajouté (route, méthode, paramètres, permissions, exemple de requête et de réponse).
