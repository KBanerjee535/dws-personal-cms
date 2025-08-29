<?php
/**
 * The main template file
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists
 *
 * Methods for TimberHelper can be found in the /lib sub-directory
 *
 * @package  WordPress
 * @subpackage  Timber
 * @since   Timber 0.1
 */

$context          = Timber::context();
$context['posts'] = new Timber\PostQuery();
$templates        = array( 'index.twig' );



if ( is_home() ) {
	array_unshift( $templates, 'front-page.twig', 'home.twig' );
}
$context['page_specific_style_sheets'] = array(
  '/css/pages/blog.css'
);
$context['blog_title'] = get_theme_opt('blog-banner-title');
$context['blog_content'] = get_theme_opt('blog-banner-content');
$context['blog_button_text'] = get_theme_opt('blog-banner-button-text');
$context['blog_button_url'] = get_theme_opt('blog-banner-button-url');
$context['blog_banner_image'] = get_theme_opt('blog-banner-image');
$context['blog_tag'] = Timber::get_terms('post_tag');



Timber::render( $templates, $context );
