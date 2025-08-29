<?php
/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * To generate specific templates for your pages you can use:
 * /mytheme/templates/page-mypage.twig
 * (which will still route through this PHP file)
 * OR
 * /mytheme/page-mypage.php
 * (in which case you'll want to duplicate this file and save to the above path)
 *
 * Methods for TimberHelper can be found in the /lib sub-directory
 *
 * @package  WordPress
 * @subpackage  Timber
 * @since    Timber 0.1
 */



$context = Timber::context();
$timber_post     = new Timber\Post();
$context['post'] = $timber_post;

$project_args = array(
	'post_type'              => array( 'projects' ),
	'nopaging'               => true,
	'posts_per_page'         => '4',
);

$post_id = get_the_ID();
$context['projects'] = new Timber\PostQuery($project_args);;
$context['display_sidebar'] = get_post_meta( $post_id, 'page_meta_display_sidebar', true );
$sidebar_name = get_post_meta( $post_id, 'page_meta_sidebar', true );
$context['sidebar'] = Timber::get_widgets($sidebar_name);
$context['site_wrapper_class'] = get_post_meta($post_id, 'page_meta_wrapper_class', true);
$context['page_specific_style_sheets'] = get_post_meta($post_id, 'page_meta_stylesheets', true);
$context['page_specific_scripts'] = get_post_meta($post_id, 'page_meta_scripts', true);
$context['page_meta_hide_title'] = get_post_meta($post_id, 'page_meta_hide_title', true);
$context['page_meta_social_icons'] = get_post_meta($post_id, 'page_meta_social_icons', true);
$context['page_css'] = get_post_meta($post_id, 'page_css', true);


$css_optimized = get_theme_opt('css-optimize');
$js_optimized = get_theme_opt('js-optimize');

if ($css_optimized) {
  $stylesheets = get_post_meta($post_id, 'page_meta_stylesheets', true) ? get_post_meta($post_id, 'page_meta_stylesheets', true) : array();
	$file_name = $timber_post->post_name . '-page';
  $cssURL = minifyCSS($stylesheets, $file_name);
	$context['page_specific_style_sheets'] = array($cssURL);
}

if ($js_optimized) {
  $scripts = get_post_meta($post_id, 'page_meta_scripts', true) ? get_post_meta($post_id, 'page_meta_scripts', true) : array();
  $file_name = $timber_post->post_name . '-page';
  $jsURL = minifyJS($scripts, $file_name);
	$context['page_specific_js'] = $jsURL;
}


// Render block specific stylesheet
$block_stylesheets = array();
if ( has_blocks( $timber_post->post_content ) ) {
  $blocks = parse_blocks( $timber_post->post_content );

  foreach($blocks as $row ) {
    $blockName = $row['blockName'];

    $blockName = str_replace('lazyblock/', 'lazyblock-', $blockName);
    $sheet = '/blocks/' . $blockName . '/block.css';
    if ($css_optimized) {
      $stylesheet =  '/blocks/' . $blockName . '/block.css';
    } else  {
      $stylesheet = get_stylesheet_directory_uri() . $sheet;
    }


    // If blocks include lazyblock then push unique block list into an array
    if (!in_array($stylesheet, $block_stylesheets) &&  strpos($blockName, 'lazyblock') !== false && file_exists(get_stylesheet_directory() . $sheet)) {
      array_push($block_stylesheets, $stylesheet);
    }

  }

}


if ($css_optimized) {
  $file_name = $timber_post->post_name . '-block';
  if (!file_exists($cssURL)) {
    $cssURL = minifyCSS($block_stylesheets, $file_name);
    
  }
  $context['block_style_sheets'] = array($cssURL);
  
} else {
  $context['block_style_sheets'] = $block_stylesheets;
}
// $context['page_specific_style_sheets'] = array();




Timber::render( array( 'page-' . $timber_post->post_name . '.twig', 'page.twig' ), $context );
