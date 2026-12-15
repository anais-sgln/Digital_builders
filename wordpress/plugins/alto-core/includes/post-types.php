<?php
/**
 * Type de contenu « Projet ».
 */

defined( 'ABSPATH' ) || exit;

/**
 * Déclare le type de contenu « Projet ».
 * Appelée sur `init` et à l'activation du plugin (avant flush_rewrite_rules).
 */
function alto_core_register_post_types(): void {
	register_post_type( 'projet', array(
		'labels'       => array(
			'name'                  => __( 'Projets', 'alto-core' ),
			'singular_name'         => __( 'Projet', 'alto-core' ),
			'menu_name'             => __( 'Projets', 'alto-core' ),
			'all_items'             => __( 'Tous les projets', 'alto-core' ),
			'add_new'               => __( 'Ajouter', 'alto-core' ),
			'add_new_item'          => __( 'Ajouter un projet', 'alto-core' ),
			'edit_item'             => __( 'Modifier le projet', 'alto-core' ),
			'new_item'              => __( 'Nouveau projet', 'alto-core' ),
			'view_item'             => __( 'Voir le projet', 'alto-core' ),
			'view_items'            => __( 'Voir les projets', 'alto-core' ),
			'search_items'          => __( 'Rechercher des projets', 'alto-core' ),
			'not_found'             => __( 'Aucun projet trouvé.', 'alto-core' ),
			'not_found_in_trash'    => __( 'Aucun projet dans la corbeille.', 'alto-core' ),
			'archives'              => __( 'Archives des projets', 'alto-core' ),
			'featured_image'        => __( 'Image principale', 'alto-core' ),
			'set_featured_image'    => __( 'Définir l’image principale', 'alto-core' ),
			'remove_featured_image' => __( 'Retirer l’image principale', 'alto-core' ),
			'use_featured_image'    => __( 'Utiliser comme image principale', 'alto-core' ),
			'item_published'        => __( 'Projet publié.', 'alto-core' ),
			'item_updated'          => __( 'Projet mis à jour.', 'alto-core' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-building',
		'rewrite'      => array( 'slug' => 'projets' ),
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	) );
}
add_action( 'init', 'alto_core_register_post_types' );
