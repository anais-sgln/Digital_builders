<?php
/**
 * Plugin Name:       Alto Core
 * Description:       Fonctionnalités métier du site Alto (type « Projet », champs SCF versionnés).
 * Version:           0.1.0
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            Digital Builders
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       alto-core
 */

defined( 'ABSPATH' ) || exit;

define( 'ALTO_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once ALTO_CORE_DIR . 'includes/post-types.php';
require_once ALTO_CORE_DIR . 'includes/fields-json.php';

/*
 * Régénère les règles de réécriture pour que /projets/ fonctionne
 * dès l'activation, sans passer par Réglages > Permaliens.
 */
register_activation_hook( __FILE__, function () {
	alto_core_register_post_types();
	flush_rewrite_rules();
} );

register_deactivation_hook( __FILE__, function () {
	unregister_post_type( 'projet' );
	flush_rewrite_rules();
} );
