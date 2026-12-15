# Sécurité

Ce document distingue ce qui est **en place** de ce qui reste **à faire**. Une exigence n'est validée qu'après un test.

## État actuel

| Mesure | État |
|---|---|
| HTTPS en local (certificat LocalWP approuvé) | En place |
| Aucun secret dans le dépôt (recherche effectuée le 15/12/2026) | Vérifié |
| `.gitignore` excluant `wp-config.php`, `.env*`, clés, bases, sauvegardes, journaux | En place |
| Accès direct aux fichiers PHP bloqué (`defined( 'ABSPATH' ) \|\| exit;`) | En place dans tous les fichiers PHP |
| Identifiant administrateur différent de `admin` | En place |
| Erreurs PHP journalisées, non affichées (`WP_DEBUG_LOG` / `WP_DEBUG_DISPLAY false`) | En place en local |
| Extensions limitées (4 / 6) et issues de wordpress.org | En place |
| Compte client avec rôle Éditeur (pas administrateur) | À faire |
| Rôle technique à permissions minimales pour n8n | À faire |
| Protection des formulaires et des endpoints | À faire (aucun formulaire ni endpoint personnalisé pour l'instant) |
| Mises à jour automatiques des extensions (benchmark, risque n°1) | À configurer en production |

## Règles de développement

**Entrées** : tout ce qui vient de l'utilisateur ou d'une requête est assaini à l'entrée (`sanitize_text_field`, `sanitize_email`, `absint`, `esc_url_raw`, `wp_kses_post`) et validé (type, format, longueur).

**Sorties** : tout affichage est échappé au dernier moment (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).

**Formulaires et actions d'administration** : nonce (`wp_nonce_field` / `check_admin_referer` ou `wp_verify_nonce`) **et** vérification de capacité (`current_user_can`).

**Base de données** : `$wpdb->prepare()` pour toute requête contenant une variable.

**Endpoints REST** : `permission_callback` toujours défini ; `args` avec `validate_callback` et `sanitize_callback` ; réponses sans données sensibles.

**Secrets** (clés Brevo, secret des webhooks n8n) : constantes dans `wp-config.php` ou variables d'environnement, jamais dans le dépôt. Un fichier `.env.example` sans valeurs réelles peut documenter les noms attendus.

**Erreurs** : corriger la cause ; ne jamais masquer une erreur (`@`, `error_reporting(0)`) pour faire disparaître un avertissement.

## Rôles prévus

| Rôle | Utilisateur | Droits |
|---|---|---|
| Administrateur | Équipe de développement | Tout |
| Éditeur | Client | Contenus (pages, articles, projets, médias) ; pas d'extensions, de thèmes, d'utilisateurs ni de réglages |
| Technique (sur mesure) | n8n | Uniquement les capacités nécessaires aux échanges prévus |

## Accessibilité (WCAG 2.2 AA / RGAA)

Objectif à tester pendant le développement (rien n'est validé à ce stade). En place : désactivation des animations si `prefers-reduced-motion`, attribut `lang` de la page (`fr-FR`). À prévoir : contrastes, navigation au clavier, focus visible, textes alternatifs obligatoires, alternative au viewer 360°, audit avec un outil (axe, WAVE) et tests manuels.
