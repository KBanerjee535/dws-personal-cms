<?php

add_action( 'cmb2_admin_init', 'wp_twig_events_metabox' );

/**
 * Define the metabox and field configurations.
 */
function wp_twig_events_metabox() {

	/**
	 * Initiate the metabox
	 */
	$page_meta = new_cmb2_box( array(
		'id'            => 'post_metabox',
		'title'         => __( 'Page Options', 'wp_twig' ),
		'object_types'  => array( 'events', ), // Post type
		'context'       => 'normal',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		'closed'     => false, // Keep the metabox closed by default
	) );

  $page_meta->add_field( array(
		'name'             => 'Slider Images',
		'id'               => 'page_meta_gallery_image',
		'type'             => 'file_list',
    'query_args' => array(
      'type' => array(
       'image/gif',
       'image/jpeg',
       'image/png',
       'image/svg+xml',
      ),
   ),
   'preview_size' => 'large',
	) );

  $page_meta->add_field( array(
		'name'             => 'Event unic class',
		'id'               => 'page_meta_unic_class',
		'type'             => 'text',
		'default'          => '',
	) );

}