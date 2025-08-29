<?php

add_action( 'cmb2_admin_init', 'wp_twig_careers_metabox' );

/**
 * Define the metabox and field configurations.
 */
function wp_twig_careers_metabox() {

	/**
	 * Initiate the metabox
	 */
	$page_meta = new_cmb2_box( array(
		'id'            => 'career_post_metabox',
		'title'         => __( 'Career Post Options', 'wp_twig' ),
		'object_types'  => array( 'careers', ), // Post type
		'context'       => 'normal',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		'closed'     => false, // Keep the metabox closed by default
	) );

	$page_meta->add_field( array(
		'name'             => 'Vacancies',
		'id'               => 'career_meta_vacancies',
		'type'             => 'text',
	) );
  $page_meta->add_field( array(
		'name'             => 'Availability:',
		'id'               => 'career_meta_availability',
		'type'             => 'text',
  ) );
  $page_meta->add_field( array(
		'name'             => 'Experience Level:',
		'id'               => 'career_meta_experience_level',
		'type'             => 'text',
	) );
  $page_meta->add_field( array(
		'name'             => 'Languages:',
		'id'               => 'career_meta_languages',
		'type'             => 'text',
  ) );
  $group_field_id=$page_meta->add_field( array(
      'id'          => 'career_skills_group',
      'type'        => 'group',
      'options'     => array(
          'group_title'       => __( 'Skill {#}', 'cmb2' ),
          'add_button'        => __( 'Add Another Entry', 'cmb2' ),
          'remove_button'     => __( 'Remove Entry', 'cmb2' ),
          'sortable'          => true,
      ),
  ) );
  $page_meta->add_group_field( $group_field_id, array(
    'name' => 'Skill Title',
    'id'   => 'title',
    'type' => 'text',
  ) );
}