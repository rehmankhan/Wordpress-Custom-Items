<?php
/*====== Add Saperate Amplify Property Section ===*/
function registerAmplifyProperty() { 
	/**
	 * Post Type: Amplify Manage Property.
	 */
	$labels = [
		"name" => esc_html__( "Manage Property", "hello-elementor" ),
		"singular_name" => esc_html__( "Manage Property", "hello-elementor" ),
	];
	$args = [
		"label" => esc_html__( "Manage Property", "hello-elementor" ),
		"labels" => $labels,
		"description" => "This post type is fetching from  Amplify Sandication Property and store in separate Post type. ",
		"public" => true,
		"publicly_queryable" => true,
		"show_ui" => true,
		"show_in_rest" => true,
		"rest_base" => "",
		"rest_controller_class" => "WP_REST_Posts_Controller",
		"rest_namespace" => "wp/v2",
		"has_archive" => false,
		"show_in_menu" => true,
		"show_in_nav_menus" => true,
		"delete_with_user" => false,
		"exclude_from_search" => false,
		"capability_type" => "post",
		"map_meta_cap" => true,
		"hierarchical" => false,
		"can_export" => false,
		"rewrite" => [ "slug" => "properties", "with_front" => true ],
		"query_var" => true,
		"supports" => [ "title", "editor", "thumbnail", "excerpt", "trackbacks", "custom-fields", "revisions", "author", "page-attributes", "post-formats" ],
		"taxonomies" => [ "category", "post_tag" ],
		"show_in_graphql" => false,
	];

	register_post_type( "properties", $args );
}

function cptui_register_my_cpts_newsfeed() {

	/**
	 * Post Type: Manage Property.
	 */

	$labels = [
		"name" => esc_html__( "Manage Property", "hello-elementor" ),
		"singular_name" => esc_html__( "Manage Property", "hello-elementor" ),
	];

	$args = [
		"label" => esc_html__( "Manage Property", "hello-elementor" ),
		"labels" => $labels,
		"description" => "This post type is fetching from Amplify Sandication Property and store in separate Post type. ",
		"public" => true,
		"publicly_queryable" => true,
		"show_ui" => true,
		"show_in_rest" => true,
		"rest_base" => "",
		"rest_controller_class" => "WP_REST_Posts_Controller",
		"rest_namespace" => "wp/v2",
		"has_archive" => false,
		"show_in_menu" => true,
		"show_in_nav_menus" => true,
		"delete_with_user" => false,
		"exclude_from_search" => false,
		"capability_type" => "post",
		"map_meta_cap" => true,
		"hierarchical" => false,
		"can_export" => false,
		"rewrite" => [ "slug" => "properties", "with_front" => true ],
		"query_var" => true,
		"supports" => [ "title", "editor", "thumbnail", "excerpt", "trackbacks", "custom-fields", "revisions", "author", "page-attributes", "post-formats" ],
		"taxonomies" => [ "category", "post_tag" ],
		"show_in_graphql" => false,
	];

	register_post_type( "properties", $args );
}
?>