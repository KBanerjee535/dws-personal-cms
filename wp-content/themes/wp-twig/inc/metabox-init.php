<?php

add_action( 'cmb2_admin_init', 'wp_twig_page_metabox' );

/**
 * Define the metabox and field configurations.
 */
function wp_twig_page_metabox() {

	/**
	 * Initiate the metabox
	 */
	$page_meta = new_cmb2_box( array(
		'id'            => 'page_metabox',
		'title'         => __( 'Page Options', 'wp_twig' ),
		'object_types'  => array( 'page', ), // Post type
		'context'       => 'normal',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		'closed'     => false, // Keep the metabox closed by default
	) );


	$page_meta->add_field( array(
		'name'             => 'Display Sidebar',
		'id'               => 'page_meta_display_sidebar',
		'type'             => 'select',
		'show_option_none' => true,
		'default'          => 'no',
		'options'          => array(
			'yes' => __( 'Yes', 'wp_twig' ),
			'no'   => __( 'No', 'wp_twig' ),
		),
	) );

	$page_meta->add_field( array(
		'name'             => 'Choose sidebar',
		'id'               => 'page_meta_sidebar',
		'type'             => 'select',
		'show_option_none' => true,
		'default'          => 'blog_sidebar',
		'options'          => array(
			'blog_sidebar' => __( 'Blog Sidebar', 'wp_twig' ),
			'page_sidebar'   => __( 'Page Sidebar', 'wp_twig' ),
			'shop_sidebar'   => __( 'Shop Sidebar', 'wp_twig' ),
		),
	) );

	$page_meta->add_field( array(
		'name'             => 'Page wrapper class',
		'id'               => 'page_meta_wrapper_class',
		'type'             => 'text',
		'show_option_none' => true,
		'default'          => '',
	) );

	$page_meta->add_field( array(
		'name'             => 'Hide default page title',
		'id'               => 'page_meta_hide_title',
		'type'             => 'checkbox',
		'show_option_none' => true,
		'default'          => '',
  ) );

  $page_meta->add_field( array(
		'name'             => 'Show social icons',
		'id'               => 'page_meta_social_icons',
		'type'             => 'checkbox',
		'show_option_none' => true,
		'default'          => '',
	) );


	$page_meta_assets = new_cmb2_box( array(
		'id'            => 'page_assets',
		'title'         => __( 'Page Styles and Scripts', 'wp_twig' ),
		'object_types'  => array( 'page', ), // Post type
		'context'       => 'normal',
		'priority'      => 'high',
		'show_names'    => true, // Show field names on the left
		'closed'     => false, // Keep the metabox closed by default
	) );

	$page_meta_assets->add_field( array(
		'name'             => 'Page Specific stylesheet',
		'id'               => 'page_meta_stylesheets',
		'description' => 'Example: css/main.css',
		'type'             => 'text',
		'show_option_none' => true,
		'repeatable' => true,
		'default'          => '',
	) );
	$page_meta_assets->add_field( array(
		'name'             => 'Page specific scripts',
		'id'               => 'page_meta_scripts',
		'type'             => 'text',
		'show_option_none' => true,
		'repeatable' => true,
		'default'          => '',
	) );

	$page_meta_assets->add_field( array(
		'name'             => 'Page Redirection',
		'id'               => 'page_redirection',
		'type'             => 'text_url',
	) );

    $page_meta_assets->add_field( array(
		'name'             => 'CSS Code',
		'id'               => 'page_css',
		'type'             => 'textarea',
	) );



}

add_action( 'cmb2_admin_init', 'dws_register_user_profile_metabox' );

function dws_register_user_profile_metabox() {

/**
 * Metabox for the user profile screen
 */
$cmb_user = new_cmb2_box( array(
    'id'               => 'dws_user_edit',
    'title'            => esc_html__( 'User Profile Metabox', 'cmb2' ), // Doesn't output for user boxes
    'object_types'     => array( 'user' ), // Tells CMB2 to use user_meta vs post_meta
    'show_names'       => true,
    'new_user_section' => 'add-new-user', // where form will show on new user page. 'add-existing-user' is only other valid option.
) );

$cmb_user->add_field( array(
    'name'     => esc_html__( 'Extra Info', 'cmb2' ),
    'desc'     => esc_html__( '', 'cmb2' ),
    'id'       => 'dws_user_extra_info',
    'type'     => 'title',
    'on_front' => false,
) );

$cmb_user->add_field( array(
    'name'    => esc_html__( 'Photo', 'cmb2' ),
    'desc'    => esc_html__( '', 'cmb2' ),
    'id'      => 'dws_user_avatar',
    'type'    => 'hidden',
    'attributes' => array(
        'readonly' => 'readonly',
    ),
) );
$cmb_user->add_field( array(
    'name'    => esc_html__( 'CV', 'cmb2' ),
    'desc'    => esc_html__( '', 'cmb2' ),
    'id'      => 'dws_user_cv',
    'type'    => 'hidden',
    'attributes' => array(
        'readonly' => 'readonly',
    ),

) );
$cmb_user->add_field( array(
    'name'    => esc_html__( 'Identity Proof', 'cmb2' ),
    'desc'    => esc_html__( '', 'cmb2' ),
    'id'      => 'dws_user_identityproof',
    'type'    => 'hidden',
    'attributes' => array(
        'readonly' => 'readonly',
    ),
) );
$cmb_user->add_field( array(
    'name'    => esc_html__( 'Address Proof', 'cmb2' ),
    'desc'    => esc_html__( '', 'cmb2' ),
    'id'      => 'dws_user_address',
    'type'    => 'hidden',
    'attributes' => array(
        'readonly' => 'readonly',
    ),
) );
$cmb_user->add_field( array(
    'name'    => esc_html__( 'Last Salary Slip', 'cmb2' ),
    'desc'    => esc_html__( '', 'cmb2' ),
    'id'      => 'dws_user_salaryslip',
    'type'    => 'hidden',
    'attributes' => array(
        'readonly' => 'readonly',
    ),
) );
$cmb_user->add_field( array(
    'name' => esc_html__( 'Phone', 'cmb2' ),
    'desc' => esc_html__( 'User Ph No', 'cmb2' ),
    'id'   => 'dws_user_phno',
    'type' => 'text',
    'attributes' => array(
        'readonly' => 'readonly',
    ),
) );
$cmb_user->add_field( array(
    'name' => esc_html__( 'Verification', 'cmb2' ),
    'desc' => esc_html__( 'Unique verification for user', 'cmb2' ),
    'id'   => 'dws_user_verify',
    'type' => 'text',
    'attributes' => array(
        'readonly' => 'readonly',
    ),
) );
$cmb_user->add_field( array(
    'name' => esc_html__( 'Visited', 'cmb2' ),
    'desc' => esc_html__( 'User visited to mail URL', 'cmb2' ),
    'id'   => 'dws_user_visited',
    'type' => 'checkbox',

) );


$cmb_user->add_field(array(
    'name' => __('Status', 'cmb2'),
    'id' =>  'user_status',
    'type' => 'select',
    'show_option_none' => true,
    // Use an options callback
    'options_cb' => 'userStatus',
));



} // End of cmb2_admin_init function

function cpt_for_quizs(){
    //metaboxes for single page

$cmb_quiz = new_cmb2_box( array(
    'id'               => 'dws_quiz_edit',
    'title'            => esc_html__( 'Quiz Metabox', 'cmb2' ), // Doesn't output for user boxes
    'object_types'     => array( 'quizpage' ), // Tells CMB2 to use user_meta vs post_meta
    'show_names'       => true,
) );

$cmb_quiz->add_field( array(
    'name'     => esc_html__( 'Extra Info', 'cmb2' ),
    'desc'     => esc_html__( '', 'cmb2' ),
    'id'       => 'dws_quiz_extra_info',
    'type'     => 'title',
) );
$cmb_quiz->add_field( array(
    'name' => esc_html__( 'Top Text', 'cmb2' ),
    'desc' => esc_html__( 'Top text of start quiz page', 'cmb2' ),
    'id'   => 'dws_quiz_top_text',
    'type' => 'text',
) );
$cmb_quiz->add_field( array(
    'name' => esc_html__( 'Welcome Text', 'cmb2' ),
    'desc' => esc_html__( 'Welcome text of start quiz page', 'cmb2' ),
    'id'   => 'dws_quiz_welcome_text',
    'type' => 'text',
) );
$cmb_quiz->add_field( array(
    'name' => esc_html__( 'Quiz Slogan', 'cmb2' ),
    'desc' => esc_html__( 'Quiz Slogan of start quiz page', 'cmb2' ),
    'id'   => 'dws_quiz_slogan_text',
    'type' => 'text',
) );
$cmb_quiz->add_field( array(
    'name'    => 'Top Image',
    'desc'    => 'Upload an image or enter an URL.',
    'id'      => 'dws_quiz_image',
    'type'    => 'file',
    // Optional:
    'options' => array(
        'url' => true, // Hide the text input for the url
    ),
    'text'    => array(
        'add_upload_file_text' => 'Add File' // Change upload button text. Default: "Add or Upload File"
    ),
    // query_args are passed to wp.media's library query.
    'query_args' => array(

        'type' => array(
            'image/gif',
            'image/jpeg',
            'image/png',
        ),
    ),
    'preview_size' => 'large', // Image size to use when previewing in the admin.
) );
}
add_action( 'cmb2_admin_init', 'cpt_for_quizs' );



function userStatus() {
    // return a standard options array
    return array(
        'activate' => __('Activate', 'cmb2'),
        'deactivated' => __('Deactivated', 'cmb2'),

    );
}

add_action( 'cmb2_admin_init', 'crd_repeater_metaboxes' );
/**
 * Define the metabox and field configurations.
 */
function crd_repeater_metaboxes() {
    /**
     * Initiate the metabox
     */
    $cmb = new_cmb2_box( array(
        'id'            => 'dws_product_delivery',  // Belgrove Bouncing Castles
        'title'         => 'Order Metabox',
        'desc'    => 'Upload product here',
        'object_types'  => array( 'shop_order', ), // Post type
        'context'       => 'normal',
        'priority'      => 'high',
        'show_names'    => true, // Show field names on the left
    ) );

    $blog_group_id = $cmb->add_field( array(
        'id'          => 'dws_product_uplaods',
        'type'        => 'group',
        'repeatable'  => true,
        'options'     => array(
            'group_title'   => 'Deliverable Content',
            'add_button'    => 'Add Another Content',
            'remove_button' => 'Remove Content',
            'closed'        => true,  // Repeater fields closed by default - neat & compact.
            'sortable'      => true,  // Allow changing the order of repeated groups.
        ),
    ) );
    $cmb->add_group_field( $blog_group_id, array(
        'name' => 'Order Title',
        'desc' => 'Enter the order title for the link text.',
        'id'   => 'title',
        'type' => 'text',
    ) );
    $cmb->add_group_field( $blog_group_id, array(
    'name'    => 'Content',
    'desc'    => 'Upload product here',
    'id'      => 'dws_product_delivery',
    'type'    => 'file',
    // Optional:
    'options' => array(
        'url' => true, // Hide the text input for the url
    ),
    'text'    => array(
        'add_upload_file_text' => 'Add File' // Change upload button text. Default: "Add or Upload File"
    ),

    'preview_size' => 'large', // Image size to use when previewing in the admin.
) );
}